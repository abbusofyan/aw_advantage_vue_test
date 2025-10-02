<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';

const city = ref('');
const weather = ref(null);
const loading = ref(false);
const error = ref('');

const searchWeather = async () => {
    if (!city.value.trim()) {
        error.value = 'Please enter a city name';
        return;
    }

    loading.value = true;
    error.value = '';
    weather.value = null;

    try {
        const response = await axios.post(route('weather.get'), {
            city: city.value
        });

        if (response.data.success) {
            weather.value = response.data.data;
        } else {
            error.value = response.data.message;
        }
    } catch (err) {
        if (err.response?.data?.message) {
            error.value = err.response.data.message;
        } else {
            error.value = 'Failed to fetch weather data. Please try again.';
        }
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <Head title="Weather App" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Weather App</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-8">
                            <h3 class="text-2xl font-bold mb-4 text-center">Search Weather by City</h3>
                            <div class="flex gap-4 max-w-md mx-auto">
                                <input
                                    v-model="city"
                                    @keyup.enter="searchWeather"
                                    type="text"
                                    placeholder="Enter city name..."
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                />
                                <button
                                    @click="searchWeather"
                                    :disabled="loading"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors"
                                >
                                    {{ loading ? 'Loading...' : 'Search' }}
                                </button>
                            </div>
                        </div>

                        <div v-if="error" class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg max-w-md mx-auto">
                            {{ error }}
                        </div>

                        <div v-if="weather" class="max-w-3xl mx-auto">
                            <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl shadow-xl p-8 text-white">
                                <div class="text-center mb-6">
                                    <h2 class="text-4xl font-bold">{{ weather.city }}, {{ weather.country }}</h2>
                                </div>

                                <div class="flex items-center justify-center mb-8">
                                    <img
                                        :src="weather.icon"
                                        :alt="weather.description"
                                        class="w-32 h-32"
                                    />
                                    <div class="text-center ml-6">
                                        <div class="text-6xl font-bold">{{ weather.temperature }}°C</div>
                                        <div class="text-xl mt-2 capitalize">{{ weather.description }}</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-center">
                                        <div class="text-sm opacity-90">Feels Like</div>
                                        <div class="text-2xl font-bold mt-1">{{ weather.feels_like }}°C</div>
                                    </div>
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-center">
                                        <div class="text-sm opacity-90">Humidity</div>
                                        <div class="text-2xl font-bold mt-1">{{ weather.humidity }}%</div>
                                    </div>
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-center">
                                        <div class="text-sm opacity-90">Wind Speed</div>
                                        <div class="text-2xl font-bold mt-1">{{ weather.wind_speed }} m/s</div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="weather.forecast && weather.forecast.length" class="mt-10">
                                <h3 class="text-2xl font-semibold mb-4 text-center">3 Day Forecast</h3>
                                <div class="grid grid-cols-3 sm:grid-cols-3 md:grid-cols-3 gap-4">
                                    <div
                                        v-for="(day, index) in weather.forecast"
                                        :key="index"
                                        class="bg-white shadow-md rounded-lg p-4 text-center"
                                    >
                                        <div class="text-sm text-gray-600">{{ day.date }}</div>
                                        <img
                                            :src="day.icon"
                                            :alt="day.description"
                                            class="w-16 h-16 mx-auto my-2"
                                        />
                                        <div class="font-bold text-lg">{{ day.temperature }}°C</div>
                                        <div class="text-sm capitalize text-gray-500">{{ day.description }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="!weather && !error && !loading" class="text-center text-gray-500 mt-8">
                            <svg class="w-24 h-24 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                            </svg>
                            <p class="text-xl">Enter a city name to check the weather</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
