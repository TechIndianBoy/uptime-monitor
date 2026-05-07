<template>
    <div class="page">

        <div class="card">

            <h1>
                Website Uptime Monitor
            </h1>

            <p class="subtitle">
                Monitor client websites and availability status.
            </p>

            <select
                v-model="selectedClient"
                @change="fetchWebsites"
            >
                <option value="">
                    Select Client
                </option>

                <option
                    v-for="client in clients"
                    :key="client.id"
                    :value="client.id"
                >
                    {{ client.email }}
                </option>
            </select>

            <div
                v-if="loading"
                class="message"
            >
                Loading websites...
            </div>

            <div
                v-else-if="selectedClient && !websites.length"
                class="message"
            >
                No websites found.
            </div>

            <ul v-if="websites.length">

                <li
                    v-for="website in websites"
                    :key="website.id"
                >
                    <a
                        href="#"
                        @click.prevent="confirmVisit(website.url)"
                    >
                        {{ website.url }}
                    </a>
                </li>

            </ul>

        </div>

        <div
            v-if="showModal"
            class="modal-overlay"
        >
            <div class="modal">

                <h2>
                    Confirm Navigation
                </h2>

                <p>
                    You are about to visit:
                </p>

                <p class="website-url">
                    {{ selectedWebsite }}
                </p>

                <p>
                    Do you want to continue?
                </p>

                <div class="button-group">

                    <button
                        class="continue-button"
                        @click="continueVisit"
                    >
                        Continue
                    </button>

                    <button
                        class="cancel-button"
                        @click="closeModal"
                    >
                        Cancel
                    </button>

                </div>

            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const clients = ref([]);
const websites = ref([]);

const selectedClient = ref('');
const selectedWebsite = ref('');

const showModal = ref(false);
const loading = ref(false);

const fetchClients = async () => {

    try {

        const response = await axios.get(
            '/api/clients'
        );

        clients.value = response.data;

    } catch (error) {

        console.error(error);
    }
};

const fetchWebsites = async () => {

    if (!selectedClient.value) {

        websites.value = [];

        return;
    }

    loading.value = true;

    try {

        const response = await axios.get(
            `/api/clients/${selectedClient.value}/websites`
        );

        websites.value = response.data;

    } catch (error) {

        console.error(error);

    } finally {

        loading.value = false;
    }
};

const confirmVisit = (url) => {

    selectedWebsite.value = url;

    showModal.value = true;
};

const continueVisit = () => {

    window.open(selectedWebsite.value, '_blank');

    closeModal();
};

const closeModal = () => {

    showModal.value = false;

    selectedWebsite.value = '';
};

onMounted(() => {

    fetchClients();
});
</script>

<style scoped>
.page {
    min-height: 100vh;
    background: #f5f7fb;
    padding: 40px 20px;
}

.card {
    max-width: 700px;
    margin: 0 auto;
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);

    font-family: Arial, sans-serif;
}

h1 {
    margin-bottom: 10px;
}

.subtitle {
    color: #666;
    margin-bottom: 25px;
}

select {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 25px;
}

ul {
    padding-left: 20px;
}

li {
    margin-bottom: 12px;
}

a {
    color: #2563eb;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

.message {
    color: #666;
    padding: 10px 0;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);

    display: flex;
    align-items: center;
    justify-content: center;
}

.modal {
    background: white;
    padding: 30px;
    border-radius: 12px;
    max-width: 450px;
    width: 100%;
}

.website-url {
    font-weight: bold;
    word-break: break-word;
    margin: 15px 0;
}

.button-group {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

button {
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
}

.continue-button {
    background: #2563eb;
    color: white;
}

.cancel-button {
    background: #e5e7eb;
}
</style>