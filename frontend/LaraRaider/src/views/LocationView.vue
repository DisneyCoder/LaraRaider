<script setup>
import { ref } from "vue";

import StadiaAutocomplete from "@/components/StadiaAutocomplete.vue";
import { useLocationStore } from "@/stores/location";
import { useRouter } from "vue-router";

const apiKey = import.meta.env.VITE_STADIA_API_KEY;

const location = useLocationStore();
const router = useRouter();

const handleLocationChanged = (place) => {
    console.log("Selected place:", place);

    location.$patch({
        destination: {
            name: place.name,
            address: place.for_address,
            geometry: {
                lat: place.lat,
                lng: place.lon,
            },
        },
    });
};
const handleSelectedLocation = () => {
    if (location.destination.name !== "")
        router.push({
            name: "map",
        });
};
</script>

<template>
    <div class="pt-16">
        <h1 class="text-3xl font-bold mb-4">Where You Want To Go?</h1>

        <form @submit.prevent>
            
                <div class="overflow-hidden shadow-sm sm:rounded-md max-w-sm mx-auto text-left">
                    <div class="bg-white px-4 py-5 sm:py-6">
                        <div>
                            <StadiaAutocomplete :apiKey="apiKey" @select="handleLocationChanged" />
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 text-right sm:px-6">
                        <button type="button" @click="handleSelectedLocation"
                            class="inline-flex justify-center rounded-md border border-transparent bg-black py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-gray-600 cursor-pointer focus:outline-none">
                            Find A Ride
                        </button>
                    </div>
                </div>
        </form>
    </div>

</template>
