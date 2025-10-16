<script setup>
import axios from "axios";
import { onMounted, ref } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const loginEmail = ref(null);
const loginCode = ref(null);
let text = ref("Email");
const waitingOnVerification = ref(false);

onMounted(() => {
  if (localStorage.getItem("token")) {
    router.push({
      name: "landing",
    });
  }
});

const handleLogin = () => {
  axios
    .post("https://backend.test/api/login", { email: loginEmail.value })
    .then((response) => {
      console.log(response.data);
      waitingOnVerification.value = true;
      text.value = "Verification Code";
    })
    .catch((error) => {
      console.error(error);
      alert(error.response?.data?.message || "Login failed");
    });
};
const handleVerification = () => {
  axios
    .post("https://backend.test/api/login/verify", {
      email: loginEmail.value,
      login_code: loginCode.value,
    })
    .then((response) => {
      console.log(response.data);

      // Store token in localStorage

      if (response.data) {
        localStorage.setItem("token", response.data);
      }
      router.push({
        name: "landing",
      });
    })
    .catch((error) => {
      console.error(error);
      alert(error.response?.data?.message || "Verification failed");
    });
};
</script>

<template>
  <div class="pt-16">
    <h1 class="text-3xl font-semibold mb-4">Enter Your {{ text }}</h1>
    <form
      v-if="!waitingOnVerification"
      action="#"
      @submit.prevent="handleLogin"
    >
      <div
        class="overflow-hidden shadow sm:rounded-md max-w-sm mx-auto text-left"
      >
        <div class="bg-white px-4 py-5 sm:p-6">
          <div>
            <input
              type="email"
              name="email"
              id="email"
              placeholder="noman.2863p@gmail.com"
              v-model="loginEmail"
              class="mt-1 block w-full px-3 py-2 rounded-md border border-gray-300 shadow-sm"
            />
          </div>
        </div>
        <div class="bg-gray-50 px-4 py-3 text-right sm:pd-6">
          <button
            type="submit"
            class="inline-flex justify-center rounded-md border border-transparent bg-black py-2 px-4 text-sm font-medium text-white hover:bg-gray-600 focus:outline-none cursor-pointer"
          >
            Continue
          </button>
        </div>
      </div>
    </form>
    <form v-else action="#" @submit.prevent="handleVerification">
      <div
        class="overflow-hidden shadow sm:rounded-md max-w-sm mx-auto text-left"
      >
        <div class="bg-white px-4 py-5 sm:p-6">
          <div>
            <input
              type="number"
              name="login_code"
              id="login_code"
              v-model="loginCode"
              class="mt-1 block w-full px-3 py-2 rounded-md border border-gray-300 shadow-sm"
            />
          </div>
        </div>
        <div class="bg-gray-50 px-4 py-3 text-right sm:pd-6">
          <button
            type="submit"
            class="inline-flex justify-center rounded-md border border-transparent bg-black py-2 px-4 text-sm font-medium text-white hover:bg-gray-600 focus:outline-none cursor-pointer"
          >
            Verify
          </button>
        </div>
      </div>
    </form>
  </div>
</template>
