<script setup>
import Loader from "@/components/Loader.vue";
import echo from "@/plugins/echo";
import { onMounted, onUnmounted, ref } from "vue";

// Reactive state
const connectionStatus = ref("connecting");
const tripRequests = ref([]);
const errorMessage = ref("");

let channel = null;

onMounted(() => {
  console.log("🚀 StandbyView mounted - Setting up WebSocket connection");

  try {
    // Test basic connection
    console.log("📡 Echo instance:", echo);
    console.log("📡 Echo connector:", echo.connector);
    console.log("📡 Echo options:", echo.options);

    // Create channel reference for cleanup
    channel = echo.channel("drivers");
    console.log("📡 Channel created:", channel);

    // Listen for connection events
    channel.subscribed(() => {
      console.log("✅ Successfully connected to drivers channel");
      connectionStatus.value = "connected";
      errorMessage.value = "";
    });

    channel.error((error) => {
      console.error("❌ WebSocket connection error:", error);
      connectionStatus.value = "error";
      errorMessage.value = "Connection failed. Retrying...";

      // Retry connection after 3 seconds
      setTimeout(() => {
        connectionStatus.value = "connecting";
        errorMessage.value = "";
      }, 3000);
    });

    // Listen for TripCreated events (correct syntax)
    channel.listen("TripCreated", (e) => {
      console.log("📡 TripCreated event received:", e);
      tripRequests.value.unshift({
        id: e.trip?.id || Date.now(),
        data: e,
        timestamp: new Date(),
      });
    });

    // Debug: Try alternative event names
    channel.listen(".TripCreated", (e) => {
      console.log("� .TrsipCreated event received:", e);
      tripRequests.value.unshift({
        id: e.trip?.id || Date.now(),
        data: e,
        timestamp: new Date(),
      });
    });

    channel.listen("trip-created", (e) => {
      console.log("📡 trip-created event received:", e);
      tripRequests.value.unshift({
        id: e.trip?.id || Date.now(),
        data: e,
        timestamp: new Date(),
      });
    });

    // Debug: Log all channel events
    console.log("🔍 Channel object:", channel);
    console.log("🔍 Available methods:", Object.getOwnPropertyNames(channel));
  } catch (error) {
    console.error("❌ Failed to setup WebSocket connection:", error);
    connectionStatus.value = "error";
    errorMessage.value = "Failed to initialize connection";
  }
});

onUnmounted(() => {
  console.log("🧹 Cleaning up WebSocket connection");
  if (channel) {
    channel.stopListening("TripCreated");
    echo.leaveChannel("drivers");
  }
});
</script>
<template>
  <div class="pt-16">
    <h1 class="text-3xl font-semibold mb-4">Waiting for ride request</h1>

    <!-- Connection Status -->
    <div class="mb-6">
      <div class="flex items-center justify-center space-x-2">
        <div
          class="w-3 h-3 rounded-full"
          :class="{
            'bg-yellow-500 animate-pulse': connectionStatus === 'connecting',
            'bg-green-500': connectionStatus === 'connected',
            'bg-red-500': connectionStatus === 'error',
          }"
        ></div>
        <span class="text-sm text-gray-600">
          {{
            connectionStatus === "connecting"
              ? "Connecting..."
              : connectionStatus === "connected"
              ? "Connected"
              : "Connection Error"
          }}
        </span>
      </div>

      <!-- Error Message -->
      <div v-if="errorMessage" class="mt-2 text-center">
        <p class="text-red-600 text-sm">{{ errorMessage }}</p>
      </div>
    </div>

    <!-- Loading State -->
    <div
      v-if="connectionStatus === 'connecting'"
      class="mt-8 flex justify-center"
    >
      <Loader />
    </div>

    <!-- Connected State -->
    <div v-else-if="connectionStatus === 'connected'">
      <!-- No Trip Requests -->
      <div v-if="tripRequests.length === 0" class="text-center">
        <div class="mt-8 flex justify-center mb-4">
          <div
            class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center"
          >
            <svg
              class="w-8 h-8 text-blue-600"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              ></path>
            </svg>
          </div>
        </div>
        <p class="text-gray-500">Ready to receive ride requests</p>
      </div>

      <!-- Trip Requests List -->
      <div v-else class="space-y-4">
        <h2 class="text-xl font-semibold mb-4">
          Incoming Requests ({{ tripRequests.length }})
        </h2>
        <div
          v-for="request in tripRequests"
          :key="request.id"
          class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm"
        >
          <div class="flex justify-between items-start mb-2">
            <h3 class="font-semibold text-lg">New Trip Request</h3>
            <span class="text-xs text-gray-500">
              {{ request.timestamp.toLocaleTimeString() }}
            </span>
          </div>
          <div class="text-sm text-gray-600">
            <p>
              <strong>Trip ID:</strong> {{ request.data.trip?.id || "N/A" }}
            </p>
            <p v-if="request.data.trip?.pickup_location">
              <strong>Pickup:</strong> {{ request.data.trip.pickup_location }}
            </p>
            <p v-if="request.data.trip?.destination">
              <strong>Destination:</strong> {{ request.data.trip.destination }}
            </p>
          </div>
          <div class="mt-3 flex space-x-2">
            <button
              class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700"
            >
              Accept
            </button>
            <button
              class="bg-gray-600 text-white px-4 py-2 rounded text-sm hover:bg-gray-700"
            >
              Decline
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="connectionStatus === 'error'" class="text-center">
      <div class="mt-8 flex justify-center mb-4">
        <div
          class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center"
        >
          <svg
            class="w-8 h-8 text-red-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"
            ></path>
          </svg>
        </div>
      </div>
      <p class="text-red-600 mb-4">Unable to connect to the server</p>
      <button
        @click="location.reload()"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
      >
        Retry Connection
      </button>
    </div>
  </div>
</template>
