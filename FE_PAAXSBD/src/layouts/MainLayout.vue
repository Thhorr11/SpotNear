<template>
  <div class="min-h-screen bg-sport-light">
    <Navbar />
    <main class="mx-auto min-h-[calc(100vh-145px)] max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <RouterView />
    </main>
    <Footer />
  </div>
</template>

<script setup>
import Footer from "../components/layout/Footer.vue";
import Navbar from "../components/layout/Navbar.vue";
</script>
