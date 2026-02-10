<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta charset="utf-8"/>
    <link rel="stylesheet" href="{{ asset('css/tree/globals.css?v=' . time()) }}">
    <link rel="stylesheet" href="{{ asset('css/tree/styleguide.css?v=' . time()) }}">
    <link rel="stylesheet" href="{{ asset('css/tree/style.css?v=' . time()) }}">
</head>
<body>
<div class="frame" data-model-id="121:2587">
    <div class="header-container">
        <div class="dashboard-header">
            <div class="div-2">
                <div class="div-3">
                    <button class="icon-button" aria-label="Reload" onclick="chart.fit()">
                        <img class="img" src="https://c.animaapp.com/Sf7yxZqq/img/refresh-left-square.svg"/>
                    </button>
                    <button class="icon-button" aria-label="Zoom out" onclick="chart.zoomOut()">
                        <img class="img" src="https://c.animaapp.com/Sf7yxZqq/img/search-zoom-out.svg"/>
                    </button>
                    <button class="icon-button" aria-label="Zoom in" onclick="chart.zoomIn()">
                        <img class="img" src="https://c.animaapp.com/Sf7yxZqq/img/search-zoom-in.svg"/>
                    </button>
                </div>
                <div class="form">
                    <div class="input-withaddons">
                        <input type="text" class="input-fieldtext" placeholder="ابحث"
                               oninput="filterChart(event)"/>
                        <div class="auto-added-frame">
                            <img class="img-2" src="https://c.animaapp.com/Sf7yxZqq/img/search-normal.svg"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="div-4">
            <div class="text-wrapper-2">عائلة {{ env('APP_NAME') }}</div>
            <img class="group" src="https://c.animaapp.com/Sf7yxZqq/img/group@2x.png"/>
        </div>
        <button class="element" id="moreButton" aria-label="المزيد" aria-expanded="false">
            <div class="div-7">
                <div class="text-wrapper-5">المزيد</div>
                <div class="huge-icon-menu-solid">
                    <img class="apps" src="https://c.animaapp.com/Sf7yxZqq/img/apps@2x.png"/>
                </div>
            </div>
            <div class="lights"></div>
        </button>
    </div>
    <div class="chart-container" style="padding-top: -70px;" data-tree-data="{{ route('family-tree.tree-data') }}"
         data-card="{{ asset('images/card.png') }}"></div>
    <div class="list-wrapper" id="dropdownMenu">
        <div class="list">
            <button class="element-2 menu-item">
                <div class="div-8">
                    <div class="text-wrapper-6">نبذة تعريفية عن الأسرة</div>
                    <img class="img" src="https://c.animaapp.com/Sf7yxZqq/img/info-circle.svg"/>
                </div>
                <div class="lights-2"></div>
            </button>
            <button class="element-3 menu-item">
                <div class="div-9">
                    <div class="text-wrapper-6">تواصل معنا</div>
                    <img class="img" src="https://c.animaapp.com/Sf7yxZqq/img/send-2.svg"/>
                </div>
            </button>
            <button class="element-3 menu-item">
                <div class="div-10">
                    <div class="text-wrapper-6">طلبات الاضافة والتعديل</div>
                    <img class="img" src="https://c.animaapp.com/Sf7yxZqq/img/user-edit.svg"/>
                </div>
            </button>
        </div>
    </div>
</div>
<script src="https://d3js.org/d3.v7.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/d3-org-chart@3.1.0"></script>
<script src="https://cdn.jsdelivr.net/npm/d3-flextree@2.1.2/build/d3-flextree.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
<script src="{{ asset('js/tree/script.js?v=' . time()) }}"></script>
<script src="{{ asset('js/tree/tree.js?v=' . time()) }}"></script>
</body>
</html>
