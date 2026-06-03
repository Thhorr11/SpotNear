<template>
  <div class="space-y-6">
    <div>
      <p class="text-sm font-semibold text-sport-primary">Admin</p>
      <h1 class="text-3xl font-bold text-slate-950">Data Master Kategori</h1>
      <p class="mt-1 text-sm text-slate-500">Kelola master kategori olahraga untuk form tempat fasilitas dan filter user.</p>
    </div>

    <form class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row" @submit.prevent="save">
      <BaseInput v-model="form.name" class="flex-1" label="Nama kategori" required />
      <BaseButton class="self-end" type="submit">{{ editingId ? "Update" : "Tambah" }}</BaseButton>
      <BaseButton v-if="editingId" class="self-end" variant="outline" @click="reset">Batal</BaseButton>
    </form>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
      <LoadingSpinner v-if="loading" class="m-5" />
      <template v-else>
        <div class="border-b border-slate-100 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-600">
          Daftar master kategori
        </div>
        <div v-for="category in categories" :key="category.id" class="flex items-center justify-between gap-3 border-b border-slate-100 p-4 last:border-0">
          <div>
            <p class="font-semibold text-slate-900">{{ category.name }}</p>
            <p class="text-xs text-slate-500">ID kategori: {{ category.id }}</p>
          </div>
          <div class="flex gap-2">
            <button class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-semibold" type="button" @click="edit(category)">Edit</button>
            <button class="rounded-md bg-red-50 px-3 py-1.5 text-sm font-semibold text-sport-danger" type="button" @click="remove(category.id)">Hapus</button>
          </div>
        </div>
      </template>
      <EmptyState v-if="!loading && !categories.length" title="Belum ada data master" description="Tambahkan kategori olahraga agar bisa dipilih pada form tempat fasilitas." />
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from "vue";
import BaseButton from "../../components/common/BaseButton.vue";
import BaseInput from "../../components/common/BaseInput.vue";
import EmptyState from "../../components/common/EmptyState.vue";
import LoadingSpinner from "../../components/common/LoadingSpinner.vue";
import { createCategory, deleteCategory, getAdminCategories, updateCategory } from "../../services/categoryService";

const categories = ref([]);
const editingId = ref(null);
const loading = ref(false);
const form = reactive({ name: "" });

const load = async () => {
  loading.value = true;
  categories.value = (await getAdminCategories()).data.data;
  loading.value = false;
};

const reset = () => {
  editingId.value = null;
  form.name = "";
};

const edit = (category) => {
  editingId.value = category.id;
  form.name = category.name;
};

const save = async () => {
  if (!form.name.trim()) return;
  if (editingId.value) await updateCategory(editingId.value, form);
  else await createCategory(form);
  reset();
  await load();
};

const remove = async (id) => {
  await deleteCategory(id);
  await load();
};

onMounted(load);
</script>
