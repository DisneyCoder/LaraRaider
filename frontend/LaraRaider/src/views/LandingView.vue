<script setup>
import http from '@/helper/http';
import { useRouter } from 'vue-router';



const router = useRouter()

const handleRideFinding = () => {
  router.push({
    name: 'location'
  })
}
const handleStartDriving = ()=>{
  http().get('/api/driver')
  .then((response)=>{
    if(response.data.driver){
      router.push({
        name:'standby'
      })
    } else{
      router.push({
        name:'driver'
      })
    }
  })
  .catch((error)=>{
    console.error(error)
  })
 
}

</script>

<template>
  <div class="pt-16">
    <h1 class="text-3xl font-bold mb-4">LARA RIDE</h1>
    <div class="rounded-md overflow-hidden shadow-md max-w-sm mx-auto text-left">
      <div class="bg-white px-4 py-5 sm:py-6">
        <div class="flex justify-between">
          <button
          @click="handleStartDriving"
            class="rounded-md border border-transparent bg-black py-2 px-4 text-sm font-medium text-white hover:bg-gray-800 cursor-pointer">
            Start Driving
          </button>
          <button @click="handleRideFinding"
            class="rounded-md border border-transparent bg-black py-2 px-4 text-sm font-medium text-white hover:bg-gray-800 cursor-pointer">
            Find A Ride
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
