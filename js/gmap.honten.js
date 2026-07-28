/*

Google Maps API
http://snazzymaps.com/

*/

function initialize() {
	var latlng = new google.maps.LatLng(35.001999,135.776201);/*表示したい場所の経度、緯度*/
	var myOptions = {
		zoom: 17, /*拡大比率*/
		center: new google.maps.LatLng(35.002912,135.773604), /*表示枠内の中心点*/
		mapTypeId: google.maps.MapTypeId.ROADMAP, /*表示タイプの指定*/
		mapTypeControl: false,
		scrollwheel: false
	};
	var map = new google.maps.Map(document.getElementById('gmap'), myOptions); /*マップのID取得*/

	/*スタイルのカスタマイズ*/
	var styleOptions =
[
		{
				"featureType": "landscape",
				"stylers": [
						{
								"saturation": -100
						},
						{
								"lightness": 65
						},
						{
								"visibility": "on"
						}
				]
		},
		{
				"featureType": "poi",
				"stylers": [
						{
								"saturation": -100
						},
						{
								"lightness": 51
						},
						{
								"visibility": "simplified"
						}
				]
		},
		{
				"featureType": "road.highway",
				"stylers": [
						{
								"saturation": -100
						},
						{
								"visibility": "simplified"
						}
				]
		},
		{
				"featureType": "road.arterial",
				"stylers": [
						{
								"saturation": -100
						},
						{
								"lightness": 30
						},
						{
								"visibility": "on"
						}
				]
		},
		{
				"featureType": "road.local",
				"stylers": [
						{
								"saturation": -100
						},
						{
								"lightness": 40
						},
						{
								"visibility": "on"
						}
				]
		},
		{
				"featureType": "transit",
				"stylers": [
						{
								"saturation": -100
						},
						{
								"visibility": "simplified"
						}
				]
		},
		{
				"featureType": "administrative.province",
				"stylers": [
						{
								"visibility": "off"
						}
				]
		},
		{
				"featureType": "water",
				"elementType": "labels",
				"stylers": [
						{
								"visibility": "on"
						},
						{
								"lightness": -25
						},
						{
								"saturation": -100
						}
				]
		},
		{
				"featureType": "water",
				"elementType": "geometry",
				"stylers": [
						{
								"hue": "#dec488"
						},
						{
								"lightness": -25
						},
						{
								"saturation": -97
						}
				]
		}
];

	var styledMapOptions = { name: 'HONTEN' }
	var sampleType = new google.maps.StyledMapType(styleOptions, styledMapOptions);
		map.mapTypes.set('SubtleGrayscale', sampleType);
		map.setMapTypeId('SubtleGrayscale');

	/*アイコンの取得*/
	var icon = new google.maps.MarkerImage('img/shopinfo/icon_gmap.png',
		new google.maps.Size(25,46), /*アイコンのサイズ*/
		new google.maps.Point(0,0) /*アイコンの位置*/
);
	/*マーカーの設置*/
	var markerOptions = {
		position: latlng, /*表示場所と同じ位置に設置*/
		map: map,
		icon: icon,
		title: 'HONTEN' /*マーカーのtitle*/
};
	var marker = new google.maps.Marker(markerOptions);
}
