<template>
  <div class="flex items-center gap-1">
    <button
      v-for="star in 5"
      :key="star"
      :type="interactive ? 'button' : undefined"
      class="text-lg leading-none"
      :class="star <= displayValue ? 'text-sport-warning' : 'text-slate-300'"
      :disabled="!interactive"
      @click="interactive && $emit('update:modelValue', star)"
    >
      ★
    </button>
    <span v-if="showValue" class="ml-1 text-sm font-medium text-slate-600">{{ Number(value).toFixed(1) }}</span>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  value: { type: Number, default: 0 },
  modelValue: { type: Number, default: 0 },
  interactive: { type: Boolean, default: false },
  showValue: { type: Boolean, default: true },
});

defineEmits(["update:modelValue"]);

const displayValue = computed(() => Math.round(props.interactive ? props.modelValue : props.value));
</script>
