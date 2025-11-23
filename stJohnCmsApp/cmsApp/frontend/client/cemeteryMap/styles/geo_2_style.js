var size = 0;
var placement = 'point';
function categories_geo_2(feature, value, size, resolution, labelText,
    labelFont, labelFill, bufferColor, bufferWidth, placement) {

    var valueStr = (value !== null && value !== undefined) ? value.toString() : 'default';

    switch (valueStr) {

        /* 🟩 AVAILABLE - No buyer yet (same as admin) */
        case 'Available':
            return [new ol.style.Style({
                stroke: new ol.style.Stroke({ color: 'rgba(35,35,35,1.0)', width: 2 }),
                fill: new ol.style.Fill({ color: 'rgba(0,255,0,0.7)' }) // Green
            })];

        /* 🟨 RESERVED - Payment made (first initial payment) */
        case 'Reserved':
            return [new ol.style.Style({
                stroke: new ol.style.Stroke({ color: 'rgba(35,35,35,1.0)', width: 2 }),
                fill: new ol.style.Fill({ color: 'rgba(255,255,0,0.8)' }) // Yellow
            })];

        /* 🔴 OCCUPIED - Burial added by admin/secretary */
        case 'Occupied':
            return [new ol.style.Style({
                stroke: new ol.style.Stroke({ color: 'rgba(35,35,35,1.0)', width: 2 }),
                fill: new ol.style.Fill({ color: 'rgba(255,0,0,0.8)' }) // Red
            })];

        /* 🟩 DEFAULT (Available) */
        default:
            return [new ol.style.Style({
                stroke: new ol.style.Stroke({ color: 'rgba(35,35,35,1.0)', width: 2 }),
                fill: new ol.style.Fill({ color: 'rgba(0,255,0,0.7)' }) // Green
            })];
    }
}


var style_geo_2 = function (feature, resolution) {
    var value = feature.get("status");
    
    // Hide pending items - if status is null or contains "pending", return null style
    if (!value || value === null || (typeof value === 'string' && value.toLowerCase().includes('pending'))) {
        return null;
    }
    
    var labelText = "";
    var labelFont = "13px 'Open Sans', sans-serif";
    var labelFill = "#323232";
    var bufferColor = "";
    var bufferWidth = 0;
    var placement = 'point';

    return categories_geo_2(feature, value, size, resolution, labelText,
        labelFont, labelFill, bufferColor, bufferWidth, placement);
};

