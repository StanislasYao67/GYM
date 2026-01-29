<template>
  <div v-if="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg max-w-md w-full max-h-[90vh] overflow-y-auto">
      <div class="p-6 border-b">
        <div class="flex justify-between items-center">
          <h2 class="text-xl font-bold">{{ title }}</h2>
          <button 
            @click="close"
            class="text-gray-500 hover:text-gray-700 text-2xl leading-none"
          >
            ×
          </button>
        </div>
      </div>
      
      <form @submit.prevent="handleSubmit" class="p-6">
        <slot></slot>
        
        <div class="flex space-x-3 mt-6">
          <button 
            type="submit"
            :disabled="loading"
            class="flex-1 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors"
          >
            {{ loading ? 'Enregistrement...' : submitText }}
          </button>
          <button 
            type="button"
            @click="close"
            class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors"
          >
            Annuler
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
  show: Boolean,
  title: String,
  submitText: {
    type: String,
    default: 'Enregistrer'
  },
  loading: Boolean
});

const emit = defineEmits(['close', 'submit']);

const close = () => {
  emit('close');
};

const handleSubmit = () => {
  emit('submit');
};
</script>
