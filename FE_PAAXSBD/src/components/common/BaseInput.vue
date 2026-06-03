<template>
  <label class="block">
    <span v-if="label" class="mb-1.5 block text-sm font-medium text-slate-700">{{ label }}</span>
    <textarea
      v-if="textarea"
      v-bind="$attrs"
      :value="modelValue"
      class="min-h-28 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-sport-primary focus:ring-2 focus:ring-green-100"
      :class="{ 'border-sport-danger focus:border-sport-danger focus:ring-red-100': error }"
      @input="$emit('update:modelValue', $event.target.value)"
    />
    <input
      v-else
      v-bind="$attrs"
      :value="modelValue"
      class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-sport-primary focus:ring-2 focus:ring-green-100"
      :class="{ 'border-sport-danger focus:border-sport-danger focus:ring-red-100': error }"
      @input="$emit('update:modelValue', $event.target.value)"
    />
    <span v-if="error" class="mt-1 block text-xs text-sport-danger">{{ error }}</span>
  </label>
</template>

<script setup>
defineProps({
  label: { type: String, default: "" },
  modelValue: { type: [String, Number], default: "" },
  error: { type: String, default: "" },
  textarea: { type: Boolean, default: false },
});

defineEmits(["update:modelValue"]);
</script>
