// Declare map variable globally
var map;
var hasTouchScreen;
var isSmallScreen;

// Ensure map container has dimensions before initializing
function initializeMap() {
    const mapContainer = document.getElementById('map');
    if (!mapContainer) {
        console.error('Map container not found');
        return;
    }
    
    // Check if container has dimensions
    const containerWidth = mapContainer.offsetWidth || mapContainer.clientWidth;
    const containerHeight = mapContainer.offsetHeight || mapContainer.clientHeight;
    
    if (containerWidth === 0 || containerHeight === 0) {
        // Wait a bit and try again
        setTimeout(initializeMap, 100);
        return;
    }
    
    map = new ol.Map({
        target: 'map',
        renderer: 'canvas',
        layers: layersList,
        view: new ol.View({
             maxZoom: 28, minZoom: 19
        })
    });
    
    // Make map globally accessible
    window.map = map;
    
    //small screen definition
    hasTouchScreen = map.getViewport().classList.contains('ol-touch');
    isSmallScreen = window.innerWidth < 650;
    
    // Update map size to ensure it renders correctly
    setTimeout(() => {
        if (map && map.updateSize) {
            map.updateSize();
        }
    }, 100);
    
    //initial view - epsg:3857 coordinates if not "Match project CRS"
    setTimeout(() => {
        if (map && map.getView) {
            const size = map.getSize();
            if (size && size[0] > 0 && size[1] > 0) {
                map.getView().fit([13391212.697298, 1780930.559764, 13391525.534497, 1781118.817074], size);
            } else {
                // If size is still 0, try again
                setTimeout(() => {
                    if (map && map.getSize) {
                        const retrySize = map.getSize();
                        if (retrySize && retrySize[0] > 0 && retrySize[1] > 0) {
                            map.getView().fit([13391212.697298, 1780930.559764, 13391525.534497, 1781118.817074], retrySize);
                        }
                    }
                }, 200);
            }
        }
    }, 200);
    
    // Continue with rest of initialization
    initializeMapControls();
}

// Move all map-dependent code here
function initializeMapControls() {
    if (!map) {
        setTimeout(initializeMapControls, 100);
        return;
    }

////controls container

    //top left container
    var topLeftContainer = new ol.control.Control({
        element: (() => {
            var topLeftContainer = document.createElement('div');
            topLeftContainer.id = 'top-left-container';
            return topLeftContainer;
        })(),
    });
    map.addControl(topLeftContainer)

    //bottom left container
    var bottomLeftContainer = new ol.control.Control({
        element: (() => {
            var bottomLeftContainer = document.createElement('div');
            bottomLeftContainer.id = 'bottom-left-container';
            return bottomLeftContainer;
        })(),
    });
    map.addControl(bottomLeftContainer)
  
    //top right container
    var topRightContainer = new ol.control.Control({
        element: (() => {
            var topRightContainer = document.createElement('div');
            topRightContainer.id = 'top-right-container';
            return topRightContainer;
        })(),
    });
    map.addControl(topRightContainer)

    //bottom right container
    var bottomRightContainer = new ol.control.Control({
        element: (() => {
            var bottomRightContainer = document.createElement('div');
            bottomRightContainer.id = 'bottom-right-container';
            return bottomRightContainer;
        })(),
    });
    map.addControl(bottomRightContainer)

//popup
var container = document.getElementById('popup');
var content = document.getElementById('popup-content');
var closer = document.getElementById('popup-closer');
var sketch;

closer.onclick = function() {
    container.style.display = 'none';
    closer.blur();
    return false;
};
var overlayPopup = new ol.Overlay({
    element: container,
	autoPan: true,
	positioning: 'bottom-center',
	offset: [0, -60] // Offset upward to position above pin/buttons (reduced to bring closer)
});
map.addOverlay(overlayPopup);
// Make overlayPopup globally accessible
window.overlayPopup = overlayPopup;
    
    
var NO_POPUP = 0
var ALL_FIELDS = 1

/**
 * Returns either NO_POPUP, ALL_FIELDS or the name of a single field to use for
 * a given layer
 * @param layerList {Array} List of ol.Layer instances
 * @param layer {ol.Layer} Layer to find field info about
 */
function getPopupFields(layerList, layer) {
    // Determine the index that the layer will have in the popupLayers Array,
    // if the layersList contains more items than popupLayers then we need to
    // adjust the index to take into account the base maps group
    var idx = layersList.indexOf(layer) - (layersList.length - popupLayers.length);
    return popupLayers[idx];
}

//highligth collection
var collection = new ol.Collection();
var featureOverlay = new ol.layer.Vector({
    map: map,
    source: new ol.source.Vector({
        features: collection,
        useSpatialIndex: false // optional, might improve performance
    }),
    style: [new ol.style.Style({
        stroke: new ol.style.Stroke({
            color: '#f00',
            width: 1
        }),
        fill: new ol.style.Fill({
            color: 'rgba(255,0,0,0.1)'
        }),
    })],
    updateWhileAnimating: true, // optional, for instant visual feedback
    updateWhileInteracting: true // optional, for instant visual feedback
});

var doHighlight = false;
var doHover = false;

function createPopupField(currentFeature, currentFeatureKeys, layer) {
    var popupText = '';
    
    for (var i = 0; i < currentFeatureKeys.length; i++) {
        var key = currentFeatureKeys[i];
        
        // Skip geometry, layerObject, and idO
        if (key == 'geometry' || key == 'layerObject' || key == 'idO') {
            continue;
        }
        
        // Skip all status fields - let manual code handle showing normalized status
        var keyLower = key.toLowerCase();
        if (keyLower === 'status' || key === 'Status' || key === 'Lot Status') {
            continue;
        }
        
        // Skip ownerName since it's already shown in Owner/Buyer section
        if (key === 'ownerName' || key === 'owner' || key === 'Owner' || key === 'Buyer') {
            continue;
        }
        
        var popupField = '';
        if (layer.get('fieldLabels')[key] == "hidden field") {
            continue;
        } else if (layer.get('fieldLabels')[key] == "inline label - visible with data") {
            if (currentFeature.get(key) == null) {
                continue;
            }
        }
        
        if (layer.get('fieldLabels')[key] == "inline label - always visible" ||
            layer.get('fieldLabels')[key] == "inline label - visible with data") {
            popupField += '<th>' + layer.get('fieldAliases')[key] + '</th><td>';
        } else {
            popupField += '<td colspan="2">';
        }
        if (layer.get('fieldLabels')[key] == "header label - visible with data") {
            if (currentFeature.get(key) == null) {
                continue;
            }
        }
        if (layer.get('fieldLabels')[key] == "header label - always visible" ||
            layer.get('fieldLabels')[key] == "header label - visible with data") {
            popupField += '<strong>' + layer.get('fieldAliases')[key] + '</strong><br />';
        }
        if (layer.get('fieldImages')[key] != "ExternalResource") {
            popupField += (currentFeature.get(key) != null ? autolinker.link(currentFeature.get(key).toLocaleString()) + '</td>' : '');
        } else {
            var fieldValue = currentFeature.get(key);
            if (/\.(gif|jpg|jpeg|tif|tiff|png|avif|webp|svg)$/i.test(fieldValue)) {
                popupField += (fieldValue != null ? '<img src="images/' + fieldValue.replace(/[\\\/:]/g, '_').trim() + '" /></td>' : '');
            } else if (/\.(mp4|webm|ogg|avi|mov|flv)$/i.test(fieldValue)) {
                popupField += (fieldValue != null ? '<video controls><source src="images/' + fieldValue.replace(/[\\\/:]/g, '_').trim() + '" type="video/mp4">Il tuo browser non supporta il tag video.</video></td>' : '');
            } else {
                popupField += (fieldValue != null ? autolinker.link(fieldValue.toLocaleString()) + '</td>' : '');
            }
        }
        popupText += '<tr>' + popupField + '</tr>';
    }
    return popupText;
}

var highlight;
var autolinker = new Autolinker({truncate: {length: 30, location: 'smart'}});

function onPointerMove(evt) {
    if (!doHover && !doHighlight) {
        return;
    }
    var pixel = map.getEventPixel(evt.originalEvent);
    var coord = evt.coordinate;
    var currentFeature;
    var currentLayer;
    var currentFeatureKeys;
    var clusteredFeatures;
    var clusterLength;
    var popupText = '<ul>';
    map.forEachFeatureAtPixel(pixel, function(feature, layer) {
        if (layer && feature instanceof ol.Feature && (layer.get("interactive") || layer.get("interactive") == undefined)) {
            var doPopup = false;
            for (k in layer.get('fieldImages')) {
                if (layer.get('fieldImages')[k] != "Hidden") {
                    doPopup = true;
                }
            }
            currentFeature = feature;
            currentLayer = layer;
            clusteredFeatures = feature.get("features");
            if (clusteredFeatures) {
				clusterLength = clusteredFeatures.length;
			}
            if (typeof clusteredFeatures !== "undefined") {
                if (doPopup) {
                    for(var n=0; n<clusteredFeatures.length; n++) {
                        currentFeature = clusteredFeatures[n];
                        currentFeatureKeys = currentFeature.getKeys();
                        popupText += '<li><table>'
                        // Removed duplicate layer title to prevent double display
                        popupText += createPopupField(currentFeature, currentFeatureKeys, layer);
                        
                        // Add all lot details that might not be in the default fields
                        const lotId = currentFeature.get('lotId') || currentFeature.get('LotID') || currentFeature.get('id') || '';
                        const userId = currentFeature.get('userId') || '';
                        const area = currentFeature.get('area') || '';
                        const block = currentFeature.get('block') || '';
                        const rowNumber = currentFeature.get('rowNumber') || '';
                        const lotNumber = currentFeature.get('lotNumber') || '';
                        const type = currentFeature.get('type') || '';
                        const status = currentFeature.get('status') || '';
                        const ownerName = currentFeature.get('ownerName') || '';
                        
                        // Add missing details if not already in popup
                        if (lotId && !popupText.includes('lotId')) {
                            popupText += '<tr><th>lotId</th><td>' + lotId + '</td></tr>';
                        }
                        if (userId && !popupText.includes('userId')) {
                            popupText += '<tr><th>userId</th><td>' + userId + '</td></tr>';
                        }
                        if (area && !popupText.includes('area')) {
                            popupText += '<tr><th>area</th><td>' + area + '</td></tr>';
                        }
                        if (block && !popupText.includes('block')) {
                            popupText += '<tr><th>block</th><td>' + block + '</td></tr>';
                        }
                        if (rowNumber && !popupText.includes('rowNumber')) {
                            popupText += '<tr><th>rowNumber</th><td>' + rowNumber + '</td></tr>';
                        }
                        if (lotNumber && !popupText.includes('lotNumber')) {
                            popupText += '<tr><th>lotNumber</th><td>' + lotNumber + '</td></tr>';
                        }
                        if (type && !popupText.includes('type')) {
                            popupText += '<tr><th>type</th><td>' + type + '</td></tr>';
                        }
                        if (status && !popupText.includes('status')) {
                            popupText += '<tr><th>status</th><td>' + status + '</td></tr>';
                        }
                        
                        // Add owner/buyer information for Reserved or Occupied lots
                        const normalizedStatus = status ? status.toLowerCase() : '';
                        
                        if ((normalizedStatus.includes('reserved') || normalizedStatus.includes('occupied')) && ownerName) {
                            popupText += '<tr><th>Owner/Buyer</th><td>' + ownerName + '</td></tr>';
                        }
                        
                        popupText += '</table></li>';    
                    }
                }
            } else {
                currentFeatureKeys = currentFeature.getKeys();
                if (doPopup) {
                    // Only show popup once - remove duplicate layer title
                    popupText += '<li><table>';
                    // Removed duplicate layer title to prevent double display
                    popupText += createPopupField(currentFeature, currentFeatureKeys, layer);
                    
                    // Add all lot details that might not be in the default fields
                    const lotId = currentFeature.get('lotId') || currentFeature.get('LotID') || currentFeature.get('id') || '';
                    const userId = currentFeature.get('userId') || '';
                    const area = currentFeature.get('area') || '';
                    const block = currentFeature.get('block') || '';
                    const rowNumber = currentFeature.get('rowNumber') || '';
                    const lotNumber = currentFeature.get('lotNumber') || '';
                    const type = currentFeature.get('type') || '';
                    const status = currentFeature.get('status') || '';
                    const ownerName = currentFeature.get('ownerName') || '';
                    
                    // Add missing details if not already in popup
                    if (lotId && !popupText.includes('lotId')) {
                        popupText += '<tr><th>lotId</th><td>' + lotId + '</td></tr>';
                    }
                    if (userId && !popupText.includes('userId')) {
                        popupText += '<tr><th>userId</th><td>' + userId + '</td></tr>';
                    }
                    if (area && !popupText.includes('area')) {
                        popupText += '<tr><th>area</th><td>' + area + '</td></tr>';
                    }
                    if (block && !popupText.includes('block')) {
                        popupText += '<tr><th>block</th><td>' + block + '</td></tr>';
                    }
                    if (rowNumber && !popupText.includes('rowNumber')) {
                        popupText += '<tr><th>rowNumber</th><td>' + rowNumber + '</td></tr>';
                    }
                    if (lotNumber && !popupText.includes('lotNumber')) {
                        popupText += '<tr><th>lotNumber</th><td>' + lotNumber + '</td></tr>';
                    }
                    if (type && !popupText.includes('type')) {
                        popupText += '<tr><th>type</th><td>' + type + '</td></tr>';
                    }
                    if (status && !popupText.includes('status')) {
                        popupText += '<tr><th>status</th><td>' + status + '</td></tr>';
                    }
                    
                    // Add owner/buyer information for Reserved or Occupied lots
                    const normalizedStatus = status ? status.toLowerCase() : '';
                    
                    if ((normalizedStatus.includes('reserved') || normalizedStatus.includes('occupied')) && ownerName) {
                        popupText += '<tr><th>Owner/Buyer</th><td>' + ownerName + '</td></tr>';
                    }
                    
                    popupText += '</table></li>';
                }
            }
        }
    });
    if (popupText == '<ul>') {
        popupText = '';
    } else {
        popupText += '</ul>';
    }
    
	if (doHighlight) {
        if (currentFeature !== highlight) {
            if (highlight) {
                featureOverlay.getSource().removeFeature(highlight);
            }
            if (currentFeature) {
                var featureStyle
                if (typeof clusteredFeatures == "undefined") {
					var style = currentLayer.getStyle();
					var styleFunction = typeof style === 'function' ? style : function() { return style; };
					featureStyle = styleFunction(currentFeature)[0];
				} else {
					featureStyle = currentLayer.getStyle().toString();
				}

                if (currentFeature.getGeometry().getType() == 'Point' || currentFeature.getGeometry().getType() == 'MultiPoint') {
                    var radius
					if (typeof clusteredFeatures == "undefined") {
						radius = featureStyle.getImage().getRadius();
					} else {
						radius = parseFloat(featureStyle.split('radius')[1].split(' ')[1]) + clusterLength;
					}

                    highlightStyle = new ol.style.Style({
                        image: new ol.style.Circle({
                            fill: new ol.style.Fill({
                                color: "#ffff00"
                            }),
                            radius: radius
                        })
                    })
                } else if (currentFeature.getGeometry().getType() == 'LineString' || currentFeature.getGeometry().getType() == 'MultiLineString') {

                    var featureWidth = featureStyle.getStroke().getWidth();

                    highlightStyle = new ol.style.Style({
                        stroke: new ol.style.Stroke({
                            color: '#ffff00',
                            lineDash: null,
                            width: featureWidth
                        })
                    });

                } else {
                    highlightStyle = new ol.style.Style({
                        fill: new ol.style.Fill({
                            color: '#ffff00'
                        })
                    })
                }
                featureOverlay.getSource().addFeature(currentFeature);
                featureOverlay.setStyle(highlightStyle);
            }
            highlight = currentFeature;
        }
    }

    if (doHover) {
        if (popupText) {
			content.innerHTML = popupText;
            container.style.display = 'block';
            overlayPopup.setPosition(coord);
        } else {
            container.style.display = 'none';
            closer.blur();
        }
    }
};

map.on('pointermove', onPointerMove);

var popupContent = '';
var popupCoord = null;
var featuresPopupActive = false;
// Make popupContent globally accessible
window.popupContent = popupContent;

function updatePopup() {
    if (popupContent) {
        content.innerHTML = popupContent;
        container.style.display = 'block';
		overlayPopup.setPosition(popupCoord);
    } else {
        container.style.display = 'none';
        closer.blur();
    }
    // Update global reference
    window.popupContent = popupContent;
} 

function onSingleClickFeatures(evt) {
    if (doHover || sketch) {
        return;
    }
    if (!featuresPopupActive) {
        featuresPopupActive = true;
    }
    var pixel = map.getEventPixel(evt.originalEvent);
    var coord = evt.coordinate;
    var currentFeature;
    var currentFeatureKeys;
    var clusteredFeatures;
    var popupText = '<ul>';
    var featureProcessed = false; // Track if we've processed a feature to prevent duplicates
    
    map.forEachFeatureAtPixel(pixel, function(feature, layer) {
        if (layer && feature instanceof ol.Feature && (layer.get("interactive") || layer.get("interactive") === undefined)) {
            // Only process the first feature to prevent duplicates
            if (featureProcessed) {
                return;
            }
            
            var doPopup = false;
            for (var k in layer.get('fieldImages')) {
                if (layer.get('fieldImages')[k] !== "Hidden") {
                    doPopup = true;
                }
            }
            
            if (!doPopup) {
                return;
            }
            
            featureProcessed = true; // Mark that we've processed a feature
            currentFeature = feature;
            clusteredFeatures = feature.get("features");
            if (typeof clusteredFeatures !== "undefined") {
                if (doPopup) {
                    for(var n = 0; n < clusteredFeatures.length; n++) {
                        currentFeature = clusteredFeatures[n];
                        currentFeatureKeys = currentFeature.getKeys();
                        popupText += '<li><table>';
                        // Removed duplicate layer title to prevent double display
                        popupText += createPopupField(currentFeature, currentFeatureKeys, layer);
                        
                        // Add all lot details that might not be in the default fields
                        const lotId = currentFeature.get('lotId') || currentFeature.get('LotID') || currentFeature.get('id') || '';
                        const userId = currentFeature.get('userId') || '';
                        const area = currentFeature.get('area') || '';
                        const block = currentFeature.get('block') || '';
                        const rowNumber = currentFeature.get('rowNumber') || '';
                        const lotNumber = currentFeature.get('lotNumber') || '';
                        const type = currentFeature.get('type') || '';
                        const status = currentFeature.get('status') || '';
                        const ownerName = currentFeature.get('ownerName') || '';
                        
                        // Add missing details if not already in popup
                        if (lotId && !popupText.includes('lotId')) {
                            popupText += '<tr><th>lotId</th><td>' + lotId + '</td></tr>';
                        }
                        if (userId && !popupText.includes('userId')) {
                            popupText += '<tr><th>userId</th><td>' + userId + '</td></tr>';
                        }
                        if (area && !popupText.includes('area')) {
                            popupText += '<tr><th>area</th><td>' + area + '</td></tr>';
                        }
                        if (block && !popupText.includes('block')) {
                            popupText += '<tr><th>block</th><td>' + block + '</td></tr>';
                        }
                        if (rowNumber && !popupText.includes('rowNumber')) {
                            popupText += '<tr><th>rowNumber</th><td>' + rowNumber + '</td></tr>';
                        }
                        if (lotNumber && !popupText.includes('lotNumber')) {
                            popupText += '<tr><th>lotNumber</th><td>' + lotNumber + '</td></tr>';
                        }
                        if (type && !popupText.includes('type')) {
                            popupText += '<tr><th>type</th><td>' + type + '</td></tr>';
                        }
                        if (status && !popupText.includes('status')) {
                            popupText += '<tr><th>status</th><td>' + status + '</td></tr>';
                        }
                        
                        // Add owner/buyer information for Reserved or Occupied lots
                        const normalizedStatus = status ? status.toLowerCase() : '';
                        
                        if ((normalizedStatus.includes('reserved') || normalizedStatus.includes('occupied')) && ownerName) {
                            popupText += '<tr><th>Owner/Buyer</th><td>' + ownerName + '</td></tr>';
                        }
                        
                        popupText += '</table></li>';    
                    }
                }
            } else {
                currentFeatureKeys = currentFeature.getKeys();
                if (doPopup) {
                    popupText += '<li><table>';
                    // Removed duplicate layer title to prevent double display
                    popupText += createPopupField(currentFeature, currentFeatureKeys, layer);
                    
                    // Add all lot details that might not be in the default fields
                    const lotId = currentFeature.get('lotId') || currentFeature.get('LotID') || currentFeature.get('id') || '';
                    const userId = currentFeature.get('userId') || '';
                    const area = currentFeature.get('area') || '';
                    const block = currentFeature.get('block') || '';
                    const rowNumber = currentFeature.get('rowNumber') || '';
                    const lotNumber = currentFeature.get('lotNumber') || '';
                    const type = currentFeature.get('type') || '';
                    const status = currentFeature.get('status') || '';
                    const ownerName = currentFeature.get('ownerName') || '';
                    
                    // Add missing details if not already in popup
                    if (lotId && !popupText.includes('lotId')) {
                        popupText += '<tr><th>lotId</th><td>' + lotId + '</td></tr>';
                    }
                    if (userId && !popupText.includes('userId')) {
                        popupText += '<tr><th>userId</th><td>' + userId + '</td></tr>';
                    }
                    if (area && !popupText.includes('area')) {
                        popupText += '<tr><th>area</th><td>' + area + '</td></tr>';
                    }
                    if (block && !popupText.includes('block')) {
                        popupText += '<tr><th>block</th><td>' + block + '</td></tr>';
                    }
                    if (rowNumber && !popupText.includes('rowNumber')) {
                        popupText += '<tr><th>rowNumber</th><td>' + rowNumber + '</td></tr>';
                    }
                    if (lotNumber && !popupText.includes('lotNumber')) {
                        popupText += '<tr><th>lotNumber</th><td>' + lotNumber + '</td></tr>';
                    }
                    if (type && !popupText.includes('type')) {
                        popupText += '<tr><th>type</th><td>' + type + '</td></tr>';
                    }
                    if (status && !popupText.includes('status')) {
                        popupText += '<tr><th>status</th><td>' + status + '</td></tr>';
                    }
                    
                    // Add owner/buyer information for Reserved or Occupied lots
                    const normalizedStatus = status ? status.toLowerCase() : '';
                    
                    if ((normalizedStatus.includes('reserved') || normalizedStatus.includes('occupied')) && ownerName) {
                        popupText += '<tr><th>Owner/Buyer</th><td>' + ownerName + '</td></tr>';
                    }
                    
                    popupText += '</table>';
                }
            }
        }
    });
    if (popupText === '<ul>') {
        popupText = '';
    } else {
        popupText += '</ul>';
    }
	
	// Clear previous popup content before setting new content
	popupContent = popupText;
    popupCoord = coord;
    // Update global reference
    window.popupContent = popupContent;
    // Show popup but position it at bottom to avoid covering pin and edit button
    updatePopup();
}

function onSingleClickWMS(evt) {
    if (doHover || sketch) {
        return;
    }
    if (!featuresPopupActive) {
        popupContent = '';
    }
    var coord = evt.coordinate;
    var viewProjection = map.getView().getProjection();
    var viewResolution = map.getView().getResolution();

    for (var i = 0; i < wms_layers.length; i++) {
        if (wms_layers[i][1] && wms_layers[i][0].getVisible()) {
            var url = wms_layers[i][0].getSource().getFeatureInfoUrl(
                evt.coordinate, viewResolution, viewProjection, {
                    'INFO_FORMAT': 'text/html',
                });
            if (url) {
                const wmsTitle = wms_layers[i][0].get('popuplayertitle');
                var ldsRoller = '<div id="lds-roller"><img class="lds-roller-img" style="height: 25px; width: 25px;"></img></div>';

                popupCoord = coord;
                popupContent += ldsRoller;
                updatePopup();

                var timeoutPromise = new Promise((resolve, reject) => {
                    setTimeout(() => {
                        reject(new Error('Timeout exceeded'));
                    }, 5000); // (5 second)
                });

                // Function to try fetch with different option
                function tryFetch(urls) {
                    if (urls.length === 0) {
                        return Promise.reject(new Error('All fetch attempts failed'));
                    }
                    return fetch(urls[0])
                        .then((response) => {
                            if (response.ok) {
                                return response.text();
                            } else {
                                throw new Error('Fetch failed');
                            }
                        })
                        .catch(() => tryFetch(urls.slice(1))); // Try next URL
                }

                // List of URLs to try
                // The first URL is the original, the second is the encoded version, and the third is the proxy
                const urlsToTry = [
                    url,
                    encodeURIComponent(url),
                    'https://api.allorigins.win/raw?url=' + encodeURIComponent(url)
                ];

                Promise.race([tryFetch(urlsToTry), timeoutPromise])
                    .then((html) => {
                        if (html.indexOf('<table') !== -1) {
                            popupContent += '<a><b>' + wmsTitle + '</b></a>';
                            popupContent += html + '<p></p>';
                            updatePopup();
                        }
                    })
                    .finally(() => {
                        setTimeout(() => {
                            var loaderIcon = document.querySelector('#lds-roller');
                            if (loaderIcon) loaderIcon.remove();
                        }, 500); // (0.5 second)
                    });
            }
        }
    }
}

map.on('singleclick', onSingleClickFeatures);
map.on('singleclick', onSingleClickWMS);

//get container
var topLeftContainerDiv = document.getElementById('top-left-container')
var bottomLeftContainerDiv = document.getElementById('bottom-left-container')
var bottomRightContainerDiv = document.getElementById('bottom-right-container')

//title

//abstract


//geolocate



//measurement





//geocoder


//layer search


//scalebar


//layerswitcher






//attribution
var bottomAttribution = new ol.control.Attribution({
  collapsible: false,
  collapsed: false,
  className: 'bottom-attribution'
});
map.addControl(bottomAttribution);

var attributionList = document.createElement('li');
attributionList.innerHTML = `
	<a href="https://github.com/qgis2web/qgis2web">qgis2web</a> &middot;
	<a href="https://openlayers.org/">OpenLayers</a> &middot;
	<a href="https://qgis.org/">QGIS</a>	
`;
var bottomAttributionUl = bottomAttribution.element.querySelector('ul');
if (bottomAttributionUl) {
  bottomAttribution.element.insertBefore(attributionList, bottomAttributionUl);
}


// Disable "popup on hover" or "highlight on hover" if ol-control mouseover
var preDoHover = doHover;
var preDoHighlight = doHighlight;
var isPopupAllActive = false;
document.addEventListener('DOMContentLoaded', function() {
	if (doHover || doHighlight) {
		var controlElements = document.getElementsByClassName('ol-control');
		for (var i = 0; i < controlElements.length; i++) {
			controlElements[i].addEventListener('mouseover', function() { 
				doHover = false;
				doHighlight = false;
			});
			controlElements[i].addEventListener('mouseout', function() {
				doHover = preDoHover;
				if (isPopupAllActive) { return }
				doHighlight = preDoHighlight;
			});
		}
	}
});


//move controls inside containers, in order
    //zoom
    var zoomControl = document.getElementsByClassName('ol-zoom')[0];
    if (zoomControl) {
        topLeftContainerDiv.appendChild(zoomControl);
    }
    //geolocate
    if (typeof geolocateControl !== 'undefined') {
        topLeftContainerDiv.appendChild(geolocateControl);
    }
    //measure
    if (typeof measureControl !== 'undefined') {
        topLeftContainerDiv.appendChild(measureControl);
    }
    //geocoder
    var searchbar = document.getElementsByClassName('photon-geocoder-autocomplete ol-unselectable ol-control')[0];
    if (searchbar) {
        topLeftContainerDiv.appendChild(searchbar);
    }
    //search layer
    var searchLayerControl = document.getElementsByClassName('search-layer')[0];
    if (searchLayerControl) {
        topLeftContainerDiv.appendChild(searchLayerControl);
    }
    //scale line
    var scaleLineControl = document.getElementsByClassName('ol-scale-line')[0];
    if (scaleLineControl) {
        scaleLineControl.className += ' ol-control';
        bottomLeftContainerDiv.appendChild(scaleLineControl);
    }
    //attribution
    var attributionControl = document.getElementsByClassName('bottom-attribution')[0];
    if (attributionControl) {
        bottomRightContainerDiv.appendChild(attributionControl);
    }
}

// Initialize map when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeMap);
} else {
    // DOM is already loaded
    initializeMap();
}