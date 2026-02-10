<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Order;
use ArPHP\I18N\Arabic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class InvoiceService
{
    /**
     * Check if a string contains Arabic characters
     *
     * @param string $text
     * @return bool
     */
    private function containsArabic(string $text): bool
    {
        return preg_match('/[\x{0600}-\x{06FF}]/u', $text) > 0;
    }

    /**
     * Process Arabic text in HTML body only (skip head section)
     * This avoids processing title and meta tags which should remain as-is
     *
     * @param string $html
     * @return string
     */
    private function processArabicText(string $html): string
    {
        try {
            // Ensure HTML is properly UTF-8 encoded
            if (!mb_check_encoding($html, 'UTF-8')) {
                $detected = @mb_detect_encoding($html, ['UTF-8', 'ISO-8859-1', 'Windows-1252', 'ASCII'], true);
                if ($detected && is_string($detected) && strlen($detected) > 0 && $detected !== 'UTF-8') {
                    $html = @mb_convert_encoding($html, 'UTF-8', $detected);
                }
            }
            
            // Remove any BOM if present
            $html = preg_replace('/^\xEF\xBB\xBF/', '', $html);
            
            // Split HTML into head and body sections
            if (preg_match('/^(.*?<body[^>]*>)(.*)(<\/body>.*)$/is', $html, $matches)) {
                $beforeBody = $matches[1]; // Everything before and including <body>
                $bodyContent = $matches[2]; // Content inside body
                $afterBody = $matches[3]; // Everything after </body>
                
                // Only process content inside <body> tag
                $processedBody = $this->processBodyContent($bodyContent);
                
                // Reconstruct HTML with processed body
                return $beforeBody . $processedBody . $afterBody;
            } else {
                // If no body tag found, process entire HTML (fallback)
                return $this->processBodyContent($html);
            }
            
        } catch (\Exception $e) {
            // If any error occurs, return original HTML
            Log::error('Arabic text processing failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            // Return original HTML with encoding ensured
            if (!mb_check_encoding($html, 'UTF-8')) {
                $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
            }
            return $html;
        }
    }

    /**
     * Process Arabic text in body content only
     *
     * @param string $content
     * @return string
     */
    private function processBodyContent(string $content): string
    {
        try {
            // Initialize ar-php
            $Arabic = new Arabic();
            
            // Split content into parts: tags and text content
            $parts = preg_split('/(<[^>]+>)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
            
            $processedParts = [];
            foreach ($parts as $part) {
                // If it's an HTML tag, keep it as-is
                if (preg_match('/^<[^>]+>$/', $part)) {
                    $processedParts[] = $part;
                } else {
                    // It's text content - check if it contains Arabic
                    if ($this->containsArabic($part) && trim($part) !== '') {
                        try {
                            // Process Arabic text with ar-php
                            // Use forcertl=false to avoid reversing the order
                            $processed = $Arabic->utf8Glyphs($part, 150, true, false);
                            
                            // Only use processed if it's valid UTF-8
                            if ($processed && $processed !== '' && mb_check_encoding($processed, 'UTF-8')) {
                                $processedParts[] = $processed;
                            } else {
                                $processedParts[] = $part;
                            }
                        } catch (\Exception $e) {
                            Log::debug('Failed to process Arabic text: ' . $e->getMessage());
                            $processedParts[] = $part;
                        }
                    } else {
                        // No Arabic text, keep as-is
                        $processedParts[] = $part;
                    }
                }
            }
            
            $processedContent = implode('', $processedParts);
            
            // Ensure UTF-8 encoding is maintained
            if (!mb_check_encoding($processedContent, 'UTF-8')) {
                Log::warning('Processed content encoding validation failed, using original');
                return $content;
            }
            
            return $processedContent ?: $content;
            
        } catch (\Exception $e) {
            Log::error('Body content processing failed: ' . $e->getMessage());
            return $content;
        }
    }

    /**
     * Generate PDF invoice for an order and return URL
     *
     * @param Order $order
     * @return string
     */
    public function generateOrderInvoice(Order $order): string
    {
        // Load relationships if not already loaded
        if (!$order->relationLoaded('product')) {
            $order->load('product');
        }

        // Render the view to HTML
        $html = View::make('invoices.order', ['order' => $order])->render();
        
        // Process Arabic text in the HTML
        $processedHtml = $this->processArabicText($html);

        // Load HTML with explicit UTF-8 encoding to avoid detection issues
        $pdf = Pdf::loadHTML($processedHtml, 'UTF-8')
        ->setPaper('a4', 'portrait')
        ->setOption('isRemoteEnabled', true)
        ->setOption('isHtml5ParserEnabled', true)
        ->setOption('defaultFont', 'DejaVu Sans');

        // Generate unique filename
        $fileName = 'invoices/orders/order_' . $order->id . '_' . time() . '.pdf';

        // Save to storage
        Storage::disk('public')->put($fileName, $pdf->output());

        // Return URL
        return asset('storage/' . $fileName);
    }

    /**
     * Generate PDF invoice for a donation and return URL
     *
     * @param Donation $donation
     * @return string
     */
    public function generateDonationInvoice(Donation $donation): string
    {
        // Load relationships if not already loaded
        if (!$donation->relationLoaded('donationType')) {
            $donation->load('donationType');
        }
        if (!$donation->relationLoaded('member')) {
            $donation->load('member');
        }
        if (!$donation->relationLoaded('subscribers')) {
            $donation->load(['subscribers.city', 'subscribers.branch']);
        }

        // Render the view to HTML
        $html = View::make('invoices.donation', ['donation' => $donation])->render();
        
        // Process Arabic text in the HTML
        $processedHtml = $this->processArabicText($html);

        // Load HTML with explicit UTF-8 encoding to avoid detection issues
        $pdf = Pdf::loadHTML($processedHtml, 'UTF-8')
        ->setPaper('a4', 'portrait')
        ->setOption('isRemoteEnabled', true)
        ->setOption('isHtml5ParserEnabled', true)
        ->setOption('defaultFont', 'DejaVu Sans');

        // Generate unique filename
        $fileName = 'invoices/donations/donation_' . $donation->id . '_' . time() . '.pdf';

        // Save to storage
        Storage::disk('public')->put($fileName, $pdf->output());

        // Return URL
        return asset('storage/' . $fileName);
    }
}

