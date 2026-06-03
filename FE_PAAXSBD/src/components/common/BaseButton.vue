<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition disabled:cursor-not-allowed disabled:opacity-60"
    :class="variantClasses"
  >
    <LoadingSpinner v-if="loading" size="sm" />
    <slot />
  </button>
</template>

<script setup>
import { computed } from "vue";
import LoadingSpinner from "./LoadingSpinner.vue";

const props = defineProps({
  type: { type: String, default: "button" },
  variant: { type: String, default: "primary" },
  disabled: { type: Boolean, default: false },
  loading: { type: Boolean, default: false },
});

const variantClasses = computed(() => {
  const variants = {
    primary: "bg-sport-primary text-white hover:bg-green-700",
    secondary: "bg-sport-secondary text-white hover:bg-blue-700",
    outline: "border border-slate-300 bg-white text-slate-700 hover:border-sport-primary hover:text-sport-primary",
    danger: "bg-sport-danger text-white hover:bg-red-700",
    ghost: "text-slate-700 hover:bg-slate-100",
  };

  return variants[props.variant] || variants.primary;
});
</script>
