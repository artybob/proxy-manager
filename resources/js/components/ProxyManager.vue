<template>
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Proxy Manager</h1>
            <button @click="openModal" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                + Add Proxy
            </button>
        </div>

        <div class="mb-4">
            <button @click="checkAll" class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-lg transition" :disabled="loading">
                {{ loading ? 'Checking...' : 'Check All' }}
            </button>
        </div>

        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Protocol</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Country</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Speed</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Check</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <tr v-for="proxy in proxies" :key="proxy.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm">{{ proxy.id }}</td>
                    <td class="px-6 py-4 text-sm font-mono">{{ proxy.ip }}:{{ proxy.port }}</td>
                    <td class="px-6 py-4 text-sm">{{ proxy.protocol.toUpperCase() }}</td>
                    <td class="px-6 py-4 text-sm">{{ proxy.country || '—' }}</td>
                    <td class="px-6 py-4 text-sm">{{ proxy.speed ? proxy.speed + 's' : '—' }}</td>
                    <td class="px-6 py-4">
              <span :class="[
                'px-2 py-1 text-xs rounded-full',
                proxy.status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
              ]">
                {{ proxy.status ? 'Active' : 'Inactive' }}
              </span>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ proxy.last_checked_at ? new Date(proxy.last_checked_at).toLocaleString() : 'Never' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex gap-1">
                            <button @click="editProxy(proxy)" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs transition">Edit</button>
                            <button @click="checkProxy(proxy.id)" class="bg-teal-500 hover:bg-teal-600 text-white px-2 py-1 rounded text-xs transition" :disabled="loading">Check</button>
                            <button @click="deleteProxy(proxy.id)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs transition">Delete</button>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-center mt-4">
            <span class="text-sm text-gray-600">Total: {{ meta.total || 0 }}</span>
            <div class="flex gap-2">
                <button @click="prevPage" :disabled="meta.current_page <= 1" class="px-4 py-2 bg-gray-200 rounded-lg disabled:opacity-50 hover:bg-gray-300 transition">Previous</button>
                <span class="px-4 py-2 text-sm">Page {{ meta.current_page || 1 }} of {{ meta.last_page || 1 }}</span>
                <button @click="nextPage" :disabled="meta.current_page >= meta.last_page" class="px-4 py-2 bg-gray-200 rounded-lg disabled:opacity-50 hover:bg-gray-300 transition">Next</button>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="closeModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">{{ isEdit ? 'Edit Proxy' : 'Add Proxy' }}</h2>
                <form @submit.prevent="saveProxy">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">IP Address</label>
                        <input v-model="form.ip" type="text" class="w-full border rounded-lg px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Port</label>
                        <input v-model="form.port" type="number" class="w-full border rounded-lg px-3 py-2" required min="1" max="65535">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Protocol</label>
                        <select v-model="form.protocol" class="w-full border rounded-lg px-3 py-2" required>
                            <option value="http">HTTP</option>
                            <option value="https">HTTPS</option>
                            <option value="socks4">SOCKS4</option>
                            <option value="socks5">SOCKS5</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Country (2 letters)</label>
                        <input v-model="form.country" type="text" class="w-full border rounded-lg px-3 py-2" maxlength="2" placeholder="US">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">{{ isEdit ? 'Update' : 'Create' }}</button>
                        <button type="button" @click="closeModal" class="flex-1 bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded-lg transition">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';

const proxies = ref([]);
const meta = ref({});
const loading = ref(false);
const showModal = ref(false);
const isEdit = ref(false);
const editId = ref(null);

const form = reactive({
    ip: '',
    port: '',
    protocol: 'http',
    country: ''
});

const fetchProxies = async (page = 1) => {
    try {
        const response = await axios.get('/api/proxies', { params: { per_page: 15, page } });
        proxies.value = response.data.data || [];
        meta.value = response.data.meta || {};
    } catch (error) {
        console.error('Failed to fetch proxies:', error);
    }
};

const saveProxy = async () => {
    try {
        loading.value = true;
        const url = isEdit.value ? `/api/proxies/${editId.value}` : '/api/proxies';
        const method = isEdit.value ? 'put' : 'post';
        await axios[method](url, form);
        await fetchProxies(meta.value.current_page || 1);
        closeModal();
    } catch (error) {
        console.error('Failed to save proxy:', error);
        alert('Failed to save proxy');
    } finally {
        loading.value = false;
    }
};

const editProxy = (proxy) => {
    isEdit.value = true;
    editId.value = proxy.id;
    Object.assign(form, {
        ip: proxy.ip,
        port: proxy.port,
        protocol: proxy.protocol,
        country: proxy.country || ''
    });
    showModal.value = true;
};

const deleteProxy = async (id) => {
    if (!confirm('Delete this proxy?')) return;
    try {
        await axios.delete(`/api/proxies/${id}`);
        await fetchProxies(meta.value.current_page || 1);
    } catch (error) {
        console.error('Failed to delete proxy:', error);
        alert('Failed to delete proxy');
    }
};

const checkProxy = async (id) => {
    try {
        loading.value = true;
        await axios.post(`/api/proxies/${id}/check-status`);
        await fetchProxies(meta.value.current_page || 1);
    } catch (error) {
        console.error('Failed to check proxy:', error);
        alert('Failed to check proxy');
    } finally {
        loading.value = false;
    }
};

const checkAll = async () => {
    try {
        loading.value = true;
        await axios.post('/api/proxies/check-all');
        setTimeout(async () => {
            await fetchProxies(meta.value.current_page || 1);
            loading.value = false;
        }, 3000);
    } catch (error) {
        console.error('Failed to check all proxies:', error);
        alert('Failed to check all proxies');
        loading.value = false;
    }
};

const openModal = () => {
    isEdit.value = false;
    editId.value = null;
    Object.assign(form, { ip: '', port: '', protocol: 'http', country: '' });
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
};

const prevPage = () => {
    if (meta.value.current_page > 1) fetchProxies(meta.value.current_page - 1);
};

const nextPage = () => {
    if (meta.value.current_page < meta.value.last_page) fetchProxies(meta.value.current_page + 1);
};

onMounted(() => fetchProxies());
</script>
