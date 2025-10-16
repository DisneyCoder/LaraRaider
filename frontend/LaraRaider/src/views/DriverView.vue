<script setup>
import http from "@/helper/http";
import { reactive } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const driverDetails = reactive({
  name: "",
  year: null,
  make: "",
  model: "",
  color: "",
  license_plate: "",
});
const handleFormSubmit = () => {
  http()
    .post("/api/driver", driverDetails)
    .then((response) => {
console.log('driver Info',response.data)
      router.push({
        name: "standby",
      });

    }).catch((error)=>{
      console.error(error);
      
    });
};
</script>

<template>
  <div class="min-h-screen bg-gray-100 py-10 px-4">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
      <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">
        Driver and Car Details
      </h1>

      <form action="#" class="space-y-5">
        <div>
          <input
            type="text"
            name="name"
            id="name"
            v-model="driverDetails.name"
            placeholder="Full Name"
            class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:ring-2 focus:ring-black focus:outline-none"
          />
        </div>

        <div>
          <input
            type="number"
            name="year"
            id="year"
            v-model="driverDetails.year"
            placeholder="Year (e.g., 2014)"
            class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:ring-2 focus:ring-black focus:outline-none"
          />
        </div>

        <div>
          <input
            type="text"
            name="make"
            id="make"
            v-model="driverDetails.make"
            placeholder="Make (e.g., Toyota)"
            class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:ring-2 focus:ring-black focus:outline-none"
          />
        </div>

        <div>
          <input
            type="text"
            name="model"
            id="model"
            v-model="driverDetails.model"
            placeholder="Model (e.g., Premio)"
            class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:ring-2 focus:ring-black focus:outline-none"
          />
        </div>

        <div>
          <input
            type="text"
            name="color"
            id="color"
            v-model="driverDetails.color"
            placeholder="Color (e.g., Red)"
            class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:ring-2 focus:ring-black focus:outline-none"
          />
        </div>

        <div>
          <input
            type="text"
            name="license_plate"
            id="license_plate"
            v-model="driverDetails.license_plate"
            placeholder="License Plate"
            class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:ring-2 focus:ring-black focus:outline-none"
          />
        </div>

        <div class="pt-4">
          <button
            @click.prevent="handleFormSubmit"
            type="submit"
            class="w-full bg-black text-white py-2 px-4 rounded-md hover:bg-gray-800 transition duration-200 text-sm font-semibold"
          >
            Continue
          </button>
        </div>
      </form>
    </div>
  </div>
</template>
