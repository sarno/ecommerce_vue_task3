<template>
  <div class="p-4">
    <h1 class="text-2xl font-bold mb-4">Product List</h1>

    <!-- Search & Filter -->
    <div class="flex gap-4 mb-4">
      <input v-model="filters.search" placeholder="Search..." class="input" @input="fetchProducts" />
      <input v-model.number="filters.min_price" type="number" placeholder="Min Price" class="input" @input="fetchProducts" />
      <input v-model.number="filters.max_price" type="number" placeholder="Max Price" class="input" @input="fetchProducts" />
      <input v-model="filters.category" placeholder="Category" class="input" @input="fetchProducts" />
      <button @click="openForm()" class="btn btn-primary">Add Product</button>
    </div>

    <!-- Product Table -->
    <table class="table-auto w-full border">
      <thead>
        <tr class="bg-gray-100">
          <th class="px-4 py-2">Name</th>
          <th class="px-4 py-2">Category</th>
          <th class="px-4 py-2">Price</th>
          <th class="px-4 py-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="product in products" :key="product.id" class="border-t">
          <td class="px-4 py-2">{{ product.name }}</td>
          <td class="px-4 py-2">{{ product.category }}</td>
          <td class="px-4 py-2">{{ product.price }}</td>
          <td class="px-4 py-2">
            <button @click="openForm(product)" class="btn btn-sm btn-warning">Edit</button>
            <button @click="deleteProduct(product.id)" class="btn btn-sm btn-danger">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal Form -->
  <div v-if="showForm" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white p-6 rounded w-96 shadow-lg">
        <h2 class="text-xl font-bold mb-4 text-gray-800">{{ form.id ? 'Edit' : 'Add' }} Product</h2>

      <input v-model="form.name" placeholder="Name" 
       class="w-full p-2 mb-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400 text-gray-800" />

        <input v-model="form.category" placeholder="Category" 
            class="w-full p-2 mb-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400 text-gray-800" />

        <input v-model.number="form.price" type="number" placeholder="Price" 
            class="w-full p-2 mb-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400 text-gray-800" />

        <textarea v-model="form.description" placeholder="Description" 
                class="w-full p-2 mb-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400 text-gray-800"></textarea>

        <div class="flex justify-end gap-2 mt-4">
        <button @click="saveProduct" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">{{ form.id ? 'Update' : 'Save' }}</button>
        <button @click="closeForm" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
        </div>
    </div>
    </div>

  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';

const products = ref([]);
const showForm = ref(false);
const form = reactive({ id: null, name: '', category: '', price: 0, description: '' });
const filters = reactive({ search: '', category: '', min_price: null, max_price: null });

const fetchProducts = async () => {
    try {
        const response = await axios.get('/products-data', { params: filters });
        products.value = response.data;
    } catch (error) {
        alert('Failed to fetch products');
        console.error(error);
    }
};

const openForm = (product = null) => {
    if (product) Object.assign(form, product);
    else Object.assign(form, { id: null, name: '', category: '', price: 0, description: '' });
    showForm.value = true;
};

const closeForm = () => showForm.value = false;

const saveProduct = async () => {
    try {
        if (form.id) await axios.put(`/products-data/${form.id}`, form);
        else await axios.post('/products-data', form);
        fetchProducts();
        closeForm();
    } catch (error) {
        alert('Failed to save product');
        console.error(error);
    }
};

const deleteProduct = async (id) => {
    if (!confirm('Are you sure?')) return;
    try {
        await axios.delete(`/products-data/${id}`);
        fetchProducts();
    } catch (error) {
        alert('Failed to delete product');
        console.error(error);
    }
};

onMounted(fetchProducts);
</script>

<style>
.input { border: 1px solid #ccc; padding: 0.5rem; border-radius: 0.25rem; }
.btn { padding: 0.5rem 1rem; border-radius: 0.25rem; cursor: pointer; }
.btn-primary { background-color: #3b82f6; color: white; }
.btn-secondary { background-color: #9ca3af; color: white; }
.btn-warning { background-color: #f59e0b; color: white; }
.btn-danger { background-color: #ef4444; color: white; }
.btn-sm { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
</style>
