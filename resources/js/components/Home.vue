<template>
  <div class="max-w-6xl mx-auto px-4 py-6">
    <header class="flex items-center justify-between mb-6">
      <h1 class="text-3xl font-bold tracking-tight">Supermart Admin</h1>
      <router-link
        to="/cart"
        class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md shadow-sm"
      >
        <span>Cart</span>
      </router-link>
    </header>

    <!-- FORM -->
    <section class="bg-white rounded-lg shadow-sm border p-5">
      <h2 class="text-xl font-semibold mb-4">Tambah Produk</h2>
      <form
        @submit.prevent="submit"
        class="grid grid-cols-1 md:grid-cols-2 gap-4"
      >
        <input
          v-model="form.name"
          placeholder="Nama Barang"
          class="border p-2.5 rounded-md w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        />
        <input
          v-model.number="form.price"
          placeholder="Harga"
          type="number"
          class="border p-2.5 rounded-md w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        />
        <input
          v-model.number="form.stock"
          placeholder="Stock"
          type="number"
          class="border p-2.5 rounded-md w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        />
        <input
          type="file"
          @change="chooseFile"
          accept="image/png,image/jpg,image/jpeg"
          class="border p-2.5 rounded-md w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        />
        <div class="md:col-span-2 flex justify-end">
          <button
            class="bg-blue-600 text-white px-5 py-2.5 rounded-md shadow-sm hover:bg-blue-700"
          >
            Tambahkan Produk
          </button>
        </div>
      </form>
    </section>

    <!-- TABEL -->
    <section class="bg-white rounded-lg shadow-sm border p-5 mt-6">
      <div class="flex items-center justify-between mb-3">
        <h2 class="text-xl font-semibold">Daftar Produk</h2>
        <span class="text-sm text-gray-600"
          >Total halaman: {{ products.last_page }}</span
        >
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full border text-left rounded-md overflow-hidden">
          <thead class="bg-gray-100 text-gray-700">
            <tr>
              <th class="p-2.5 border">No</th>
              <th class="p-2.5 border">Nama</th>
              <th class="p-2.5 border">Harga</th>
              <th class="p-2.5 border">Stock</th>
              <th class="p-2.5 border">Gambar</th>
              <th class="p-2.5 border">Kode</th>
              <th class="p-2.5 border text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="(p, i) in products.data"
              :key="p.id"
              class="hover:bg-gray-50"
            >
              <td class="p-2.5 border">
                {{ i + 1 + (products.current_page - 1) * products.per_page }}
              </td>
              <td class="p-2.5 border font-medium">{{ p.name }}</td>
              <td class="p-2.5 border">{{ formatRp(p.price) }}</td>
              <td class="p-2.5 border">
                <span
                  :class="
                    p.stock > 5
                      ? 'text-green-700'
                      : p.stock > 0
                      ? 'text-yellow-700'
                      : 'text-red-700'
                  "
                  class="font-semibold"
                >
                  {{ p.stock }}
                </span>
              </td>
              <td class="p-2.5 border">
                <img
                  :src="p.image_url"
                  alt="gambar"
                  class="w-16 h-16 object-cover rounded-md border"
                />
              </td>
              <td class="p-2.5 border font-mono text-sm">{{ p.code }}</td>
              <td class="p-2.5 border text-center">
                <button
                  @click="buy(p.id)"
                  class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-md shadow-sm"
                >
                  Beli
                </button>
              </td>
            </tr>
            <tr v-if="products.data.length === 0">
              <td colspan="7" class="p-4 text-center text-gray-500">
                Belum ada produk.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- PAGINATION -->
      <div class="flex flex-wrap gap-2 mt-4">
        <button
          v-for="p in products.last_page"
          :key="p"
          @click="fetchProducts(p)"
          class="px-3 py-1.5 border rounded-md hover:bg-blue-50"
          :class="
            p === products.current_page
              ? 'bg-blue-600 text-white border-blue-600'
              : 'text-gray-700'
          "
        >
          {{ p }}
        </button>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const form = ref({
  name: "",
  price: "",
  stock: "",
  image: null,
});

const products = ref({ data: [], current_page: 1, last_page: 1, per_page: 10 });

function chooseFile(e) {
  form.value.image = e.target.files[0];
}

async function submit() {
  try {
    const fd = new FormData();
    fd.append("name", form.value.name);
    fd.append("price", form.value.price);
    fd.append("stock", form.value.stock);
    fd.append("image", form.value.image);
    await axios.post("/api/products", fd);
    fetchProducts();
  } catch (e) {
    console.error(e);
    alert(
      "Gagal menyimpan produk: " + (e.response?.data?.message || e.message)
    );
  }
}

async function fetchProducts(page = 1) {
  try {
    const res = await axios.get(`/api/products?page=${page}`);
    products.value = res.data;
  } catch (e) {
    console.error(e);
    alert("Gagal memuat produk: " + (e.response?.status || e.message));
  }
}

async function buy(id) {
  try {
    await axios.post(`/api/products/${id}/buy`);
    fetchProducts(products.value.current_page);
  } catch (e) {
    console.error(e);
    alert("Gagal membeli: " + (e.response?.data?.message || e.message));
  }
}

function formatRp(n) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
  }).format(n);
}

onMounted(() => fetchProducts());
</script>

<style scoped>
</style>
