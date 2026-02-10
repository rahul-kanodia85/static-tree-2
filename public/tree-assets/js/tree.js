// Initialize tree variables
let root;
let currentZoom = 1;
const width = window.innerWidth;
const height = window.innerHeight;

// Function to check if device is mobile
function isMobileDevice() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || window.innerWidth <= 768;
}
function isSafari(){
    return /Safari/.test(navigator.userAgent) && /Apple Computer/.test(navigator.vendor);
}

// Get node dimensions based on device type
function getNodeDimensions() {
    const isMobile = isMobileDevice();
    return {
        width: isMobile ? 570 : 380, // 380 * 1.5 for mobile
        height: isMobile ? 202.5 : 135 // 135 * 1.5 for mobile
    };
}

let nodeWidth = getNodeDimensions().width;
let nodeHeight = getNodeDimensions().height;
const siblingNodesMap = new Map(); // Map to store sibling nodes by parent_id
const nodesMap = new Map(); // Map to store node IDs with their children arrays

// Initialize D3 elements
const svg = d3.select("svg");
const g = svg.append("g");

// Handle window resize
window.addEventListener('resize', () => {
    const dimensions = getNodeDimensions();
    nodeWidth = dimensions.width;
    nodeHeight = dimensions.height;

    // Update the tree layout
    if (root) {
        update(root);
    }
});

// Initialize zoom behavior
const zoom = d3.zoom()
    .scaleExtent([0.5, Infinity])
    .on("zoom", (event) => {
        g.attr("transform", event.transform);
    })
    .filter(event => {
        // Allow drag but disable zoom gestures
        return event.type === 'mousedown' ||
            event.type === 'touchstart' ||
            event.type === 'mousemove' ||
            event.type === 'touchmove';
    });

svg.call(zoom);

// Function to handle sibling visibility
function handleSiblingVisibility(node, shouldShowSiblings) {
    if (node.parent) {
        if (shouldShowSiblings) {
            // Show siblings by retrieving them from the map
            const siblings = siblingNodesMap.get(node.parent.id);
            if (siblings) {
                node.parent.children = siblings;
                siblingNodesMap.delete(node.parent.id);
            }
        } else {
            // Store siblings in the map and show only the current node
            siblingNodesMap.set(node.parent.id, node.parent.children);
            node.parent.children = [node];
        }
    }else{

        console.log("im root node");

    }
}

// Function to update button state
function updateButtonState(nodeId, isExpanded) {
    const button = document.querySelector(`[data-node-id="${nodeId}"]`);
    if (button) {
        button.textContent = isExpanded ? '-' : '+';
        button.classList.remove(isExpanded ? 'plus' : 'minus');
        button.classList.add(isExpanded ? 'minus' : 'plus');
    }
}

// Function to collapse all descendants
function collapseDescendants(node) {
    if (node.children) {
        node.children.forEach(child => {
            if (child.children) {
                child._children = child.children;
                child.children = null;
                updateButtonState(child.id, false);
            }
            collapseDescendants(child);
        });
    }
}

// Function to handle node expansion
function expandNode(node) {
    // Get children from nodesMap using node's ID
    const fetchedNode = nodesMap.get(node.data.id);
    node.children = fetchedNode._children;
    node._children = null;

    if (node !== root) {
        handleSiblingVisibility(node, false);
    }

    collapseDescendants(node);
    updateButtonState(node.id, true);
}

// Function to handle node collapse
function collapseNode(node) {
    node._children = node.children;
    node.children = null;
    handleSiblingVisibility(node, true);
    updateButtonState(node.id, false);
}

// Main toggle function
function toggleChildren(event, nodeId) {
    event.stopPropagation();
    const node = root.descendants().find(d => d.id === nodeId);
    if (node) {
        if (node.children) {
            collapseNode(node);
        } else {
            expandNode(node);
        }

        // Update the tree layout
        update(node);


    }
}

// Zoom functions
function zoomIn() {
    currentZoom = currentZoom + 0.2;
    console.log(currentZoom);
    svg.transition().duration(300).call(
        zoom.transform,
        d3.zoomIdentity.scale(currentZoom)
    );
}

function zoomOut() {
    currentZoom = Math.max(currentZoom - 0.2, 0.5);
    console.log(currentZoom);
    svg.transition().duration(300).call(
        zoom.transform,
        d3.zoomIdentity.scale(currentZoom)
    );
}

function resetView() {
    // Reset zoom
    currentZoom = 1;
    nodesMap.clear();
    siblingNodesMap.clear();
    root = d3.hierarchy(treeData, d => d.children);
    root.x0 = (width - nodeWidth) / 2;
    root.y0 = 50;

    // Populate nodesMap with node IDs as keys and deep copies of nodes as values
    root.descendants().forEach(node => {
        nodesMap.set(node.data.id, deepCopyNode(node));
    });

    console.log(nodesMap);
    collapseAll(root);
    update(root);
}

// Function to create a deep copy of a node without circular references
function deepCopyNode(node) {
    return {
        data: {
            id: node.data.id,
            parent_id: node.data.parent_id,
            name: node.data.name,
            birthYear: node.data.birthYear,
            childrenCount: node.data.childrenCount,
            imageUrl: node.data.imageUrl,
            generation_name: node.data.generation_name,
            branch_name: node.data.branch_name,
            user_id: node.data.user_id,
            email: node.data.email,
            phone_number: node.data.phone_number,
            is_alive: node.data.is_alive,
            redirect_link: node.data.redirect_link
        },
        _children: node.children
    };
}

// Initialize tree
function initializeTree() {
    currentZoom = 1;
    nodesMap.clear();
    svg.transition().duration(300).call(
        zoom.transform,
        d3.zoomIdentity
    );
    root = d3.hierarchy(treeData, d => d.children);
    root.x0 = (width - nodeWidth) / 2;
    root.y0 = 50;

    // Populate nodesMap with node IDs as keys and deep copies of nodes as values
    root.descendants().forEach(node => {
        nodesMap.set(node.data.id, deepCopyNode(node));
    });

    console.log(nodesMap);
    collapseAll(root);
    update(root);
}

// Collapse all nodes except root
function collapseAll(d) {
    if (d.children) {
        d._children = d.children;
        d._children.forEach(collapseAll);
        d.children = null;
    }
}

// Tree layout
const treeLayout = d3.tree().nodeSize([nodeWidth + 30, nodeHeight + 60]);

// Update function
function update(source) {
    const nodes = root.descendants();
    const links = root.links();

    treeLayout(root);

    // Add vertical offset to all nodes
    nodes.forEach(d => {
        d.y += 50; // Add 50px offset to y position
    });

    // Center the tree horizontally
    const minX = d3.min(nodes, d => d.x);
    const maxX = d3.max(nodes, d => d.x);

    // Calculate the exact drawing point to center the root node
    const rootNode = nodes[0];
    const targetX = (width - nodeWidth) / 2;
    const offsetX = targetX - rootNode.x;

    // Apply the offset to all nodes
    nodes.forEach(d => {
        d.x += offsetX;
    });

    // Get current transform
    const transform = d3.zoomTransform(svg.node());

    // Set transform with x=0 but keep current y and scale
    g.attr("transform", `translate(0,${transform.y}) scale(${transform.k})`);

    const node = g.selectAll("g.node")
        .data(nodes, d => d.id || (d.id = ++i));

    node.exit().remove();

    const nodeEnter = node.enter()
        .append("g")
        .attr("class", "node")
        .attr("transform", d => `translate(${source.x0},${source.y0})`);

    nodeEnter.append("foreignObject")
        .attr("width", nodeWidth)
        .attr("height", nodeHeight)
        .append("xhtml:div")
        .attr("class", "node-card")
        .attr("data-node-id", d => d.data.id)
        .html(d => {
            // Check if person is deceased
            const isDeceased = !d.data.is_alive;
            const formattedDeathYear = d.data.formatted_death_year;

            return `
            <div class="card-right">
                <img src="${d.data.imageUrl}" />
            </div>
            <div class="card-left">
                <div class="card-top-row">
                    <h3>${d.data.name}</h3>
                    <span id="details-link-btn" class="details-link">تفاصيل<span class="details-icon"> »</span></span>
                </div>
                <div class="card-bg-image" style="background: ${d.data.generationColor}">
<!--                <img src="./../../tree-assets/img/seamless-img.png" alt="" class="image-overlay">-->
<!--                    <div class="background-overlay" style=""></div>-->
                </div>
                <div class="card-info" ${isSafari() ? `style="background: ${d.data.generationColor}"` : ''}>
                    <div>
                        <div class="info-data">${d.data.birthYear}${isDeceased && formattedDeathYear ? ` - ${formattedDeathYear}` : ''}</div>
                        <div class="info-label">سنة الميلاد${isDeceased && formattedDeathYear ? ' - سنة الوفاة' : ''}</div>
                    </div>
                    <div>
                        <div class="info-data">${d.data.childrenCount}</div>
                        <div class="info-label">عدد الأبناء ${(d.data.children && d.data.children.length > 0) ? `<span class="plus-icon ${d._children ? 'plus' : 'minus'}" onclick="toggleChildren(event, ${d.id})" data-node-id="${d.id}">${d._children ? '+' : '-'}</span>` : ''}</div>
                    </div>
                </div>
            </div>
        `});

    const nodeUpdate = nodeEnter.merge(node);

    nodeUpdate.transition().duration(400)
        .attr("transform", d => `translate(${d.x},${d.y})`);

    const link = g.selectAll("path.link")
        .data(links, d => d.target.id);

    link.exit().remove();

    const curvature = 0.5;

    const linkEnter = link.enter()
        .append("path")
        .attr("class", "link")
        .attr("d", d => {
            const sx = d.source.x + nodeWidth / 2;
            const sy = d.source.y + nodeHeight;
            const tx = d.target.x + nodeWidth / 2;
            const ty = d.target.y;

            const hx1 = sx;
            const hy1 = sy + (ty - sy) * curvature;
            const hx2 = tx;
            const hy2 = ty - (ty - sy) * curvature;

            return `M${sx},${sy} C${hx1},${hy1} ${hx2},${hy2} ${tx},${ty}`;
        });

    linkEnter.merge(link)
        .transition().duration(400)
        .attr("d", d => {
            const sx = d.source.x + nodeWidth / 2;
            const sy = d.source.y + nodeHeight;
            const tx = d.target.x + nodeWidth / 2;
            const ty = d.target.y;

            const hx1 = sx;
            const hy1 = sy + (ty - sy) * curvature;
            const hx2 = tx;
            const hy2 = ty - (ty - sy) * curvature;

            return `M${sx},${sy} C${hx1},${hy1} ${hx2},${hy2} ${tx},${ty}`;
        });

    nodes.forEach(d => {
        d.x0 = d.x;
        d.y0 = d.y;
    });
}

let i = 0;

// Initialize the tree when the script loads
initializeTree();

// Add event delegation for details-link-btn to open modal and populate fields

document.addEventListener('click', function(event) {
    if (event.target.classList.contains('details-link') || event.target.closest('.details-link')) {
        // Find the node-card div
        let nodeCard = event.target.closest('.node-card');
        if (!nodeCard) return;
        
        // Get the node ID from the data attribute
        const nodeId = nodeCard.getAttribute('data-node-id');
        if (!nodeId) {
            console.error('No node ID found on card');
            return;
        }
        
        // Find the D3 node that corresponds to this card using the ID
        let nodeData = null;
        const allNodes = root.descendants();
        for (let d3Node of allNodes) {
            if (d3Node.data && d3Node.data.id === nodeId) {
                nodeData = d3Node.data;
                break;
            }
        }
        
        if (!nodeData) {
            console.error('Could not find node data for modal with ID:', nodeId);
            return;
        }
        
        // Update modal fields with the correct node data
        document.querySelector('.avatar img').src = nodeData.imageUrl || "/images/default-avatar.svg";
        const badgeElement = document.querySelector('.badge-custom');
        badgeElement.textContent = nodeData.is_alive ? 'حي' : 'متوفي';
        
        // Change background color to grey when deceased
        if (!nodeData.is_alive) {
            badgeElement.style.backgroundColor = '#6c757d'; // Bootstrap grey color
            badgeElement.style.color = '#ffffff'; // White text color
        } else {
            badgeElement.style.backgroundColor = ''; // Reset to default
            badgeElement.style.color = ''; // Reset text color to default
        }
        
        document.querySelector('.user-name').textContent = nodeData.full_name_with_ancestors || nodeData.name || '';
        document.querySelector('.info-pair .info-item:nth-child(1) span').textContent = nodeData.email || '';
        document.querySelector('.info-pair .info-item:nth-child(2) span').textContent = nodeData.phone_number || '';
        document.getElementById('user_id').textContent = nodeData.user_id || '';
        document.getElementById('generation_namne').textContent = nodeData.generation_name || '';
        document.getElementById('branch_name').textContent = nodeData.branch_name || '';
        
        // Show modal using Bootstrap
        var userModal = new bootstrap.Modal(document.getElementById('userModal'));
        userModal.show();
        window._currentNodeRedirectLink = nodeData.redirect_link || '';
    }
});

function findNodeByName(node, name) {
    if (node.name === name) return node;
    if (node.children) {
        for (let child of node.children) {
            let found = findNodeByName(child, name);
            if (found) return found;
        }
    }
    return null;
}

// In the event listener for the modal, update the detail-view-btn click to redirect to the node's redirect_link

document.querySelector('.modal-footer .btn').onclick = function() {
    if(window._currentNodeRedirectLink) {
        window.location.href = window._currentNodeRedirectLink;
    }
};
