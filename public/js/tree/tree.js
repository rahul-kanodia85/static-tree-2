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

// Select the div
const chartContainer = document.querySelector('.chart-container');
// Get the route URL from the data attribute
const treeDataUrl = chartContainer.dataset.treeData;
const backgroundImage = chartContainer.dataset.card;
const defaultImage = chartContainer.dataset.defaultImage;
// This is the data used
d3.json(treeDataUrl).then((data) => {
    chart = new d3.OrgChart()
        .nodeHeight((d) => 85 + 25)
        .nodeWidth((d) => 220 + 2)
        .childrenMargin((d) => 50)
        .compactMarginBetween((d) => 35)
        .compactMarginPair((d) => 30)
        .neighbourMargin((a, b) => 20)
        .nodeContent(function (d, i, arr, state) {
            const imageDiffVert = 25 + 2;
            return `
        <div style='width:${d.width}px;height:${d.height}px;padding-top:${imageDiffVert - 2}px;padding-left:1px;padding-right:1px'>
            <div style="
                font-family: 'Inter', sans-serif;
                background-image: url('${backgroundImage}');
                background-size: cover;
                background-position: center;
                margin-left:-1px;
                width:${d.width - 2}px;
                height:${d.height - imageDiffVert}px;
                border-radius:10px;
                border: 1px solid #E4E2E9;
            ">
            <!-- Replace ID text with image -->
                <div style="
                    top: 5px;
                    right: 8px;
                    padding: 3px;
                    border-radius: 50%;
                    overflow: hidden;
                    width: 30px;
                    height: 30px;
                    background-color: #fff;
                ">
                </div>
                <div style="
                    margin-top:${-imageDiffVert - 20}px;
                    margin-left:15px;
                    border-radius:100px;
                    width:50px;
                    height:50px;
                " ></div>
                <div style="margin-top:${-imageDiffVert - 20}px;">
                    <img src="${d.data.image || defaultImage}" style="
                    margin-top: 20px;
                    margin-left: 167px;
                    border-radius: 10px;
                    width: 47px;
                    height: 70px;" />
                </div>
                <div style="font-size:15px;color:#08011E;margin-left:21px;margin-top:-72px">${d.data.name}</div>
                <div style="color:#ffffff;margin-left:20px;margin-top:31px;font-size:10px;">${d.data.position}</div>
            </div>
        </div>
    `;
        })
        .container('.chart-container')
        .data(data)
        .render()
        .fit();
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
