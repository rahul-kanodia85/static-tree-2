<html>
<head>
    <meta charset="UTF-8"/>
</head>
<body>

<style>
    .btn {
        margin: 3px;
        color: inherit;
        text-transform: uppercase;
        word-wrap: break-word;
        white-space: normal;
        cursor: pointer;
        border: 0;
        border-radius: 0.125rem;
        -webkit-box-shadow: 0 2px 5px 0 rgb(0 0 0 / 16%),
        0 2px 10px 0 rgb(0 0 0 / 12%);
        box-shadow: 0 2px 5px 0 rgb(0 0 0 / 16%), 0 2px 10px 0 rgb(0 0 0 / 12%);
        -webkit-transition: color 0.15s ease-in-out,
        background-color 0.15s ease-in-out, border-color 0.15s ease-in-out,
        -webkit-box-shadow 0.15s ease-in-out;
        transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out,
        border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out,
        border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out,
        border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out,
        -webkit-box-shadow 0.15s ease-in-out;
        padding: 0.84rem 2.14rem;
        font-size: 0.81rem;
        display: inline-block;
        font-weight: 400;
        color: #212529;
        text-align: center;
        vertical-align: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        border: 1px solid transparent;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        border-radius: 0.25rem;
    }

    .btn-action-button {
        text-transform: lowercase;
        font-size: 11px !important;
        border-radius: 7px !important;
        color: white !important;
        padding: 4px 5px !important;
        background-color: #1d2643 !important;
    }

    .action-buttons {
        position: absolute;
        bottom: 10px;
        right: 35px;
    }
</style>
<style>
    .search-container {
        display: flex;
        justify-content: center;
        margin: 20px 0;
    }

    .search-input {
        padding: 5px 15px;
        width: 300px;
        height: 40px;
        border: 1px solid #E4E2E9;
        border-radius: 20px;
        font-family: 'Inter', sans-serif;
        outline: none;
    }

    .search-input::placeholder {
        color: #716E7B;
    }

    .search-input:focus {
        border-color: #716E7B;
        background-color: #FFFFFF;
    }
</style>
<style>
    .stats-container {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 20px 0 30px;
        font-family: 'Inter', sans-serif;
    }

    .stat-card {
        background-color: #FFFFFF;
        border: 1px solid #E4E2E9;
        border-radius: 15px;
        padding: 15px 25px;  /* Reduced padding to match smaller icons */
        min-width: 180px;    /* Slightly reduced width */
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .stat-number {
        font-size: 28px;
        font-weight: bold;
        color: #716E7B;
        margin-bottom: 8px;
    }

    .stat-label {
        color: #9CA3AF;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-icon {
        margin-bottom: 10px;
        color: #716E7B;
        display: flex;
        justify-content: center;
    }

    .icon-svg {
        width: 24px;
        height: 24px;
        opacity: 0.8;
    }
</style>
<style>
    :root {
        --primary-color: #2C3E50;    /* Deep blue-grey */
        --secondary-color: #3498DB;   /* Bright blue */
        --accent-color: #E74C3C;     /* Coral red */
        --background-color: #F8FAFC;  /* Light grey-blue */
        --card-color: #FFFFFF;
    }

    body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        background: var(--background-color);
        background-image:
            linear-gradient(135deg, rgba(44, 62, 80, 0.03) 25%, transparent 25%),
            linear-gradient(225deg, rgba(44, 62, 80, 0.03) 25%, transparent 25%),
            linear-gradient(45deg, rgba(44, 62, 80, 0.03) 25%, transparent 25%),
            linear-gradient(315deg, rgba(44, 62, 80, 0.03) 25%, transparent 25%);
        background-position: 40px 0, 40px 0, 0 0, 0 0;
        background-size: 80px 80px;
        background-repeat: repeat;
    }

    .search-container {
        background: rgba(255, 255, 255, 0.9);
        padding: 20px;
        border-radius: 30px;
        margin: 20px auto;
        max-width: 340px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .search-input {
        border-color: var(--primary-color);
    }

    .search-input:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.1);
    }

    .stat-card {
        background: var(--card-color);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .stat-number {
        color: var(--primary-color);
    }

    .stat-label {
        color: var(--secondary-color);
    }

    .stat-icon {
        color: var(--secondary-color);
    }

    .chart-container {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        padding: 20px;
        margin: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
</style>
<style>
    .fab-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 999;
    }

    .fab-main {
        width: 60px;
        height: 60px;
        background: var(--primary-color);
        border-radius: 50%;
        box-shadow: 0 3px 6px rgba(0,0,0,0.16);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .fab-main:hover {
        transform: scale(1.1);
    }

    .fab-main svg {
        width: 24px;
        height: 24px;
        color: white;
        transition: transform 0.3s ease;
    }

    .fab-main.active svg {
        transform: rotate(45deg);
    }

    .fab-options {
        position: absolute;
        bottom: 70px;
        right: 0;
        opacity: 0;
        visibility: hidden;
        display: flex;
        flex-direction: column;
        gap: 10px;
        transition: all 0.3s ease;
        transform: translateY(20px);
    }

    .fab-options.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .fab-option {
        width: auto;
        height: 40px;
        background: var(--secondary-color);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 15px;
        color: white;
        text-decoration: none;
        font-size: 14px;
        white-space: nowrap;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }

    .fab-option:hover {
        transform: scale(1.05);
    }
    .logo-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
    }

    .logo-container img {
        height: 60px; /* Adjust this value based on your logo size */
        width: auto;
        display: block;
    }
</style>
<div class="logo-container">
    <img src="{{ $familyLogo }}" alt="Al Saleh Logo">
</div>
<div class="search-container">
    <input
        type="search"
        class="search-input"
        placeholder="Search by name"
        oninput="filterChart(event)"
    />
</div>
<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon-svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <div class="stat-number">{{ $femalesCount }}</div>
        <div class="stat-label">الإناث</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon-svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <div class="stat-number">{{ $malesCount }}</div>
        <div class="stat-label">الذكور</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon-svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 4.354a4 4 0 110 5.292V4.354zM15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197L15 21zM13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div class="stat-number">{{ $totalCount }}</div>
        <div class="stat-label">أفراد العائلة</div>
    </div>
</div>
<div class="chart-container"></div>

<script src="https://d3js.org/d3.v7.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/d3-org-chart@3.1.0"></script>
<script src="https://cdn.jsdelivr.net/npm/d3-flextree@2.1.2/build/d3-flextree.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
<script>
    var chart = null;

    function filterChart(e) {
        // Get input value
        const value = e.srcElement.value;

        // Clear previous higlighting
        chart.clearHighlighting();

        // Get chart nodes
        const data = chart.data();

        // Mark all previously expanded nodes for collapse
        data.forEach((d) => (d._expanded = false));

        // Loop over data and check if input value matches any name
        data.forEach((d) => {
            if (value != '' && d.name.toLowerCase().includes(value.toLowerCase())) {
                // If matches, mark node as highlighted
                d._highlighted = true;
                d._expanded = true;
            }
        });

        // Update data and rerender graph
        chart.data(data).render().fit();

        console.log('filtering chart', e.srcElement.value);
    }

    // This is the data used
    d3.json(
        '{{ route('family-tree.tree-data') }}'
    ).then((data) => {
        console.log(data)
        chart = new d3.OrgChart()
            // .compact(false)
            // .pagingStep((d) => 5)
            // .minPagingVisibleNodes((d) => 3)
            // .pagingButton((d, i, arr, state) => {
            //     const step = state.pagingStep(d.parent);
            //     const currentIndex = d.parent.data._pagingStep;
            //     const diff = d.parent.data._directSubordinatesPaging - currentIndex;
            //     const min = Math.min(diff, step);
            //     return `
            //        <div style="margin-top:50px;">
            //           <div style="display:flex;width:170px;border-radius:20px;padding:5px 15px; padding-bottom:4px;;background-color:#E5E9F2">
            //           <div><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            //           <path d="M5.59 7.41L10.18 12L5.59 16.59L7 18L13 12L7 6L5.59 7.41ZM16 6H18V18H16V6Z" fill="#716E7B" stroke="#716E7B"/>
            //           </svg>
            //           </div><div style="line-height:2"> Show next ${min}  nodes </div></div>
            //        </div>
            //     `;
            // })
            .nodeHeight((d) => 85 + 25)
            .nodeWidth((d) => 220 + 2)
            .childrenMargin((d) => 50)
            .compactMarginBetween((d) => 35)
            .compactMarginPair((d) => 30)
            .neighbourMargin((a, b) => 20)
            .nodeContent(function (d, i, arr, state) {
                const color = '#FFFFFF';
                const imageDiffVert = 25 + 2;
                return `
                <div style='width:${
                    d.width
                }px;height:${d.height}px;padding-top:${imageDiffVert - 2}px;padding-left:1px;padding-right:1px'>
                        <div style="font-family: 'Inter', sans-serif;background-color:${color};  margin-left:-1px;width:${d.width - 2}px;height:${d.height - imageDiffVert}px;border-radius:10px;border: 1px solid #E4E2E9">
                            <div style="display:flex;justify-content:flex-end;margin-top:5px;margin-right:8px">#${
                    d.data.id
                }</div>
                            <div style="background-color:${color};margin-top:${-imageDiffVert - 20}px;margin-left:${15}px;border-radius:100px;width:50px;height:50px;" ></div>
                            <div style="margin-top:${
                    -imageDiffVert - 20
                }px;">   <img src=" ${d.data.image}" style="margin-left:${20}px;border-radius:100px;width:40px;height:40px;" /></div>
                            <div style="font-size:15px;color:#08011E;margin-left:20px;margin-top:10px">  ${
                    d.data.name
                } </div>
                            <div style="color:#716E7B;margin-left:20px;margin-top:3px;font-size:10px;"> ${
                    d.data.position
                } </div>

                        </div>
                    </div>
                            `;
            })
            .container('.chart-container')
            .data(data)
            .render();
    });

    function downloadPdf() {
        chart.exportImg({
            save: false,
            onLoad: (base64) => {
                var pdf = new jspdf.jsPDF();
                var img = new Image();
                img.src = base64;
                img.onload = function () {
                    pdf.addImage(
                        img,
                        'JPEG',
                        5,
                        5,
                        595 / 3,
                        ((img.height / img.width) * 595) / 3
                    );
                    pdf.save('chart.pdf');
                };
            },
        });
    }
</script>
<script>
    var index = 0;
    var compact = 0;
    var actNdCent = 0;
</script>

<div class="fab-container">
    <div class="fab-main" onclick="toggleFabOptions()">
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
            <path d="M3 6h18a1 1 0 1 0 0-2H3a1 1 0 1 0 0 2zm0 7h18a1 1 0 1 0 0-2H3a1 1 0 1 0 0 2zm0 7h18a1 1 0 1 0 0-2H3a1 1 0 1 0 0 2z"/>
        </svg>
    </div>
    <div class="fab-options">
        <a href="#" class="fab-option" onclick="chart.fit()">تكبير لتناسب الشاشة </a>
        <a href="#" class="fab-option" onclick='chart.layout(["right","bottom","left","top"][index++%4]).render().fit()'>تبديل الاتجاه</a>
        <a href="#" class="fab-option" onclick="chart.compact(!!(compact++%2)).render().fit()">ضغط الرسم</a>
        <a href="#" class="fab-option" onclick="chart.exportImg()">تصدير صورة</a>
        <a href="#" class="fab-option" onclick="chart.exportImg({full:true})">تصدير صورة كاملة</a>
        <a href="#" class="fab-option" onclick="chart.exportSvg()">تصدير SVG</a>
        <a href="#" class="fab-option" onclick="downloadPdf()">تصدير PDF</a>
        <a href="#" class="fab-option" onclick="chart.expandAll()">توسيع الكل</a>
        <a href="#" class="fab-option" onclick="chart.collapseAll()">طي الكل</a>
        <a href="#" class="fab-option" onclick="chart.zoomOut()">تصغير</a>
        <a href="#" class="fab-option" onclick="chart.zoomIn()">تكبير</a>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js" integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {
        // Toggle fab options
        $('.fab-main').on('click', function(e) {
            e.stopPropagation();
            $(this).toggleClass('active');
            $('.fab-options').toggleClass('show');
        });

        // Close fab options when clicking outside
        $(document).on('click', function(e) {
            const $fabContainer = $('.fab-container');
            const $fabMain = $('.fab-main');

            if (!$fabContainer.is(e.target) && $fabContainer.has(e.target).length === 0 ||
                $fabMain.is(e.target) || $fabMain.has(e.target).length > 0) {
                $('.fab-main').removeClass('active');
                $('.fab-options').removeClass('show');
            }
        });
    });
</script>
</body>
</html>
