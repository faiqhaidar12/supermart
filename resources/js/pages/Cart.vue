<template>
  <div class="max-w-6xl mx-auto px-4 py-6">
    <header class="flex items-center justify-between mb-6">
      <h1 class="text-3xl font-bold tracking-tight">Shopping Cart</h1>
      <router-link
        to="/"
        class="inline-flex items-center gap-2 text-blue-700 hover:text-blue-800 underline"
      >
        ← Kembali
      </router-link>
    </header>

    <section class="bg-white border rounded-lg shadow-sm">
      <div class="overflow-x-auto">
        <table class="min-w-full text-left">
          <thead class="bg-gray-100 text-gray-700">
            <tr>
              <th class="p-2.5 border">Produk</th>
              <th class="p-2.5 border">Harga</th>
              <th class="p-2.5 border">Qty</th>
              <th class="p-2.5 border">Subtotal</th>
              <th class="p-2.5 border">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in items" :key="item.id" class="hover:bg-gray-50">
              <td class="p-2.5 border font-medium">{{ item.product.name }}</td>
              <td class="p-2.5 border">{{ formatRp(item.product.price) }}</td>
              <td class="p-2.5 border">
                <div class="inline-flex items-center gap-2">
                  <button
                    @click="minus(item.id)"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-900 px-2 py-1 rounded-md"
                  >
                    -
                  </button>
                  <span class="px-3 font-semibold">{{ item.qty }}</span>
                  <button
                    @click="plus(item.id)"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-900 px-2 py-1 rounded-md"
                  >
                    +
                  </button>
                </div>
              </td>
              <td class="p-2.5 border">
                {{ formatRp(item.qty * item.product.price) }}
              </td>
              <td class="p-2.5 border">
                <button
                  @click="discard(item.id)"
                  class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md shadow-sm"
                >
                  Discard
                </button>
              </td>
            </tr>
            <tr v-if="items.length === 0">
              <td colspan="5" class="p-4 text-center text-gray-500">
                Cart kosong.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="md:col-start-3 bg-white border rounded-lg shadow-sm p-5">
        <div class="space-y-2 text-lg">
          <div class="flex justify-between">
            <span class="text-gray-600">Subtotal</span>
            <strong>{{ formatRp(subtotal) }}</strong>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Tambahan</span>
            <strong>{{ formatRp(19000) }}</strong>
          </div>
          <div class="border-t pt-3 flex justify-between font-semibold">
            <span>Total</span>
            <strong>{{ formatRp(grand_total) }}</strong>
          </div>
        </div>
        <button
          @click="checkout"
          class="w-full mt-4 bg-green-600 hover:bg-green-700 px-4 py-2.5 text-white rounded-md shadow-sm"
        >
          Checkout
        </button>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const items = ref([]);
const subtotal = ref(0);
const grand_total = ref(0);

async function load() {
  let res = await axios.get("/api/cart");
  items.value = res.data.items;
  subtotal.value = res.data.subtotal;
  grand_total.value = res.data.grand_total;
}

async function plus(id) {
  await axios.post(`/api/cart/${id}/plus`);
  load();
}

async function minus(id) {
  await axios.post(`/api/cart/${id}/minus`);
  load();
}

async function discard(id) {
  await axios.delete(`/api/cart/${id}`);
  load();
}

async function checkout() {
  await axios.post("/api/cart/checkout");
  load();
}

function formatRp(n) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
  }).format(n);
}

onMounted(() => load());
</script>

<style scoped>
</style>
