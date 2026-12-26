<!--    <script src="https://www.parsimap.com/js/v3.1.0/parsimap.js?key=public"></script>-->
<!--  <script src="https://pm2.parsimap.com/api/v2/parsimap.js?key=public"></script>-->
<div id="map<?=$id?>"></div>

<?php
$lat = 32.657875736955305;
$lng = 51.66955947875977;
if(!$model->isNewRecord){
    $x = $model->$attribute;
    $res = unpack("lSRID/CByteOrder/lTypeInfo/dX/dY", $x);
    $lat = $res['X'];
    $lng = $res['Y'];
    $model->$attribute = $lat.",".$lng;
}

if(isset($options['value'])){
    list($lat, $lng) = explode(",", $options['value']);
}
?>
<?=\yii\bootstrap\Html::activeHiddenInput($model, $attribute, [
        'id' => 'filed_'.$id
]);?>
<?php
$this->registerCssFile('https://cdn.map.ir/web-sdk/1.4.2/css/mapp.min.css');
$this->registerCssFile('https://cdn.map.ir/web-sdk/1.4.2/css/fa/style.css');
$this->registerJsFile('https://cdn.map.ir/web-sdk/1.4.2/js/mapp.env.js');
$this->registerJsFile('https://cdn.map.ir/web-sdk/1.4.2/js/mapp.min.js');
$this->registerCss('
#map'.$id.' {
        min-height: 100%;
        height: 100%;
    }
');
$js=<<<JS
    var app = new Mapp({
        element: '#map{$id}',
        presets: {
            latlng: {
                lat: {$lat},
                lng: {$lng},
            },
            zoom: 16,
        },
        gestureHandling: true,
        apiKey: '<?= getenv("MAP_API_KEY") ?>'
    });

    app.addLayers();
    app.addZoomControls();

    app.addGeolocation({
        history: true,
        onLoad: true,
        onLoadCallback: function(){
            console.log(app.states.user.latlng);
        },
    });






    var marker = app.addMarker({
        name: 'advanced-marker',
        latlng: {
            lat: {$lat},
            lng: {$lng},
        },
        icon: app.icons.red,

        pan: true,
        draggable: false,
        history: false,
        popup:false,
        on: {
            click: function() {
                console.log('Click callback');
            },
            contextmenu: function() {
                console.log('Contextmenu callback');
            },
        },
    });

    // Move the crosshair to the center of the map when the user pans
    app.map.on('move', function(e) {
        marker.setLatLng(app.map.getCenter());
        var pos = app.map.getCenter();
        $('#filed_{$id}').val(pos.lat+','+pos.lng)
    });
    

JS;

$this->registerJs($js);
?>