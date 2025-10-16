<script setup>
import { useLocationStore } from "@/stores/location";
import { useRouter } from "vue-router";
import { onMounted, watch } from "vue";
import http from "@/helper/http";

import StadiaMap from "@/components/StadiaMap.vue";

const location = useLocationStore();
const router = useRouter();

onMounted(async () => {
  if (location.destination.name === "") {
    router.push({
      name: "location",
    });

    return;
  }
  await location.updateCurrentLocation();
});

const handleConfirmTrip = () => {
  http()
    .post("/api/trip", {
      origin: location.current.geometry,
      destination: location.destination.geometry,
      destination_name: location.destination.name,
    })
    .then((response) => {
      console.log("trip response", response);
      router.push({
        name: "trip",
      });
    })
    .catch((error) => {
      console.error(error);
    });
};
</script>

<template>
  <div
    class="min-h-screen flex flex-col justify-center items-center bg-gray-100 antialiased font-sans"
  >
    <div class="w-full max-w-md mx-auto px-4 m-5">
      <h1 class="text-3xl font-semibold mb-2 text-center text-gray-800">
        Here's Your Trip
      </h1>

      <div class="overflow-hidden shadow-lg rounded-lg mb-4">
        <div class="bg-white px-2 py-4 sm:p-4 pb-4">
          <div>
            <p class="text-xl text-gray-700 mb-4">
              Going to <strong>{{ location.destination.name }}</strong>
            </p>
            <stadia-map class="mb-4"></stadia-map>
          </div>
        </div>

        <div
          class="bg-gray-50 px-3 py-2 text-right sm:px-4 border-t border-gray-200"
        >
          <button
            type="button"
            @click.prevent="handleConfirmTrip"
            class="inline-flex justify-center rounded-md border border-transparent bg-black py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-gray-600 cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black"
          >
            Let's Go
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
