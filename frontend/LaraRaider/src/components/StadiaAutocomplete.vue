
<script setup>
import { ref } from "vue";

const props = defineProps({
  apiKey: {
    type: String,
    required: true,
  },
});
const emit = defineEmits(["select"]);

const query = ref("");
const results = ref([]);

const onInput = async () => {
  if (query.value.length < 3) {
    results.value = [];
    return;
  }

  try {
    const res = await fetch(
      `https://api.stadiamaps.com/geocoding/v1/autocomplete?text=${encodeURIComponent(
        query.value
      )}&api_key=${props.apiKey}`
    );

    const data = await res.json();
    results.value = data.features || [];
  } catch (error) {
    console.error("Autocomplete fetch error:", error);
  }
};

const select = (item) => {
  query.value = item.properties.label;
  results.value = [];
  emit("select", {
    name:item.properties.name,
    for_address: item.properties.label,
    lat: item.geometry.coordinates[1],
    lon: item.geometry.coordinates[0],
    raw: item,
  });
};
</script>

<template>
  <div class="relative w-full max-w-md">
    <input
      v-model="query"
      @input="onInput"
      type="text"
      placeholder="Search places..."
      class="w-full px-4 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    />

    <ul
      v-if="results.length"
      class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100 text-sm"
    >
      <li
        v-for="(item, index) in results"
        :key="index"
        @click="select(item)"
        class="px-4 py-2 cursor-pointer text-gray-800 hover:bg-gray-100 border-b last:border-b-0"
      >
        {{ item.properties.label }}
      </li>
    </ul>
  </div>
</template>

