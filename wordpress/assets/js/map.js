mapboxgl.accessToken = 'pk.eyJ1IjoicGF3ZWxueWN6IiwiYSI6ImNscnE5NWw5ZzAwcjMybG1ieWNoMDFwc3gifQ.WGIHlRYY_4tmbksujANzDQ';
const map = new mapboxgl.Map({
	container: 'map', // container ID
	style: 'mapbox://styles/mapbox/streets-v12?optimize=true', // style URL
	center: [18.38077132720545, 54.57731698687295], // starting position [lng, lat]
	zoom: 11, // starting zoom
});

const marker = new mapboxgl.Marker()
.setLngLat([18.38077132720545, 54.57731698687295])
.addTo(map);

map.addControl(new mapboxgl.NavigationControl());
map.addControl(new mapboxgl.FullscreenControl());
map.scrollZoom.disable();

