<template>
  <div id="mapContainer" class="h-[500px] w-full rounded-lg shadow-lg"></div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-routing-machine/dist/leaflet-routing-machine.css';
import 'leaflet-routing-machine';
import { useLocationStore } from '@/stores/location';
import { useRouter } from 'vue-router';

const location = useLocationStore();
const router = useRouter()

const STADIA_API_KEY = import.meta.env.VITE_STADIA_API_KEY;

const map = ref(null);

onMounted(() => {

  if (location.destination.name ==='' || location.destination.geometry===null) {
    router.push({
      name:'location'
    })

    return
  }
  map.value = L.map('mapContainer').setView(
    [location.destination.geometry.lat, location.destination.geometry.lng],
    12
  );

  // Add Stadia Maps tile layer
  const stadiaStyle = 'outdoors';
  L.tileLayer(
    `https://tiles.stadiamaps.com/tiles/${stadiaStyle}/{z}/{x}/{y}{r}.png?api_key=${STADIA_API_KEY}`,
    {
      maxZoom: 27,
      attribution:
        '© <a href="https://stadiamaps.com/">Stadia Maps</a>, ' +
        '© <a href="https://openmaptiles.org/">OpenMapTiles</a> ' +
        '© <a href="http://openstreetmap.org">OpenStreetMap</a> contributors'
    }
  ).addTo(map.value);

  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const userLat = position.coords.latitude;
        const userLng = position.coords.longitude;

        map.value.setView([userLat, userLng], 12);

        L.marker([userLat, userLng])
          .addTo(map.value)
          .bindPopup('Your current location')
          .openPopup();

        L.Routing.control({
          waypoints: [
            L.latLng(userLat, userLng),
            L.latLng(location.destination.geometry.lat, location.destination.geometry.lng), // End: Destination
          ],
          routeWhileDragging: true,

          lineOptions: {
            styles: [{ color: '#3388ff', weight: 4 }], // Customize route line style
          },
          createMarker: (i, waypoint, n) => {
            // Customize markers for waypoints
            const marker = L.marker(waypoint.latLng);
            if (i === 0) {
              marker.bindPopup('Your current location');
            } else if (i === n - 1) {
              marker.bindPopup(`Destination: ${location.destination.name}`);
            }
            return marker;
          },
        }).addTo(map.value);
      },
      (error) => {
        console.error('Geolocation error:', error.message);
        alert('Unable to access your location. Showing destination only.');

        L.marker([location.destination.geometry.lat, location.destination.geometry.lng])
          .addTo(map.value)
          .bindPopup(`Destination: ${location.destination.name}`)
          .openPopup();
      }
    );
  } else {
    console.error('Geolocation is not supported by this browser.');
    alert('Geolocation is not supported. Showing destination only.');

    L.marker([location.destination.geometry.lat, location.destination.geometry.lng])
      .addTo(map.value)
      .bindPopup(`Destination: ${location.destination.name}`)
      .openPopup();
  }
});
</script>
