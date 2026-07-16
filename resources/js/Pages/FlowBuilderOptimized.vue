<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <!-- Modern Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
            </div>
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Flow Builder</h1>
              <p v-if="selectedFlow" class="text-sm text-gray-600">{{ selectedFlow.name }}</p>
            </div>
          </div>
          <div class="flex gap-3">
            <button
              @click="saveFlow"
              class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-sm font-medium flex items-center gap-2"
              :disabled="saving"
            >
              <svg v-if="!saving" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
              <svg v-else class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
              </svg>
              {{ saving ? 'Saving...' : 'Save Flow' }}
            </button>
            <button
              @click="showFlowList = true"
              class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all shadow-sm font-medium"
            >
              All Flows
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Empty State -->
      <div v-if="!selectedFlow" class="text-center py-20">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
          <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Flow Selected</h3>
        <p class="text-gray-600 mb-6">Select an existing flow or create a new one to get started</p>
        <button
          @click="showFlowList = true"
          class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-md font-medium"
        >
          Browse Flows
        </button>
      </div>

      <!-- Flow Steps -->
      <div v-else>
        <!-- Header Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
          <div class="flex justify-between items-center">
            <div>
              <h2 class="text-lg font-semibold text-gray-900">Flow Steps</h2>
              <p class="text-sm text-gray-600 mt-1">Build your conversation flow step by step</p>
            </div>
            <button
              @click="addStep"
              class="px-5 py-2.5 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition-all shadow-sm font-medium flex items-center gap-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Add Step
            </button>
          </div>
        </div>

        <!-- Steps List -->
        <div class="space-y-4">
          <TransitionGroup name="step">
            <div
              v-for="(step, index) in steps"
              :key="step.tempId || step.id"
              class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-all overflow-hidden"
            >
              <!-- Step Header -->
              <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-xl flex items-center justify-center font-bold text-lg shadow-sm">
                      {{ index + 1 }}
                    </div>
                    <div>
                      <div class="flex items-center gap-2">
                        <h3 class="font-semibold text-gray-900">
                          {{ step.question_text ? (step.question_text.substring(0, 50) + (step.question_text.length > 50 ? '...' : '')) : 'Untitled Step' }}
                        </h3>
                        <span v-if="step.is_start" class="px-2 py-0.5 bg-green-100 text-green-700 text-xs font-medium rounded-full">Start</span>
                        <span v-if="step.is_end" class="px-2 py-0.5 bg-red-100 text-red-700 text-xs font-medium rounded-full">End</span>
                      </div>
                      <p class="text-sm text-gray-600 mt-0.5">{{ step.expected_answer_type || 'text' }} answer type</p>
                    </div>
                  </div>

                  <!-- Step Actions -->
                  <div class="flex items-center gap-2">
                    <button
                      @click="moveStepUp(index)"
                      :disabled="index === 0"
                      class="p-2 text-gray-600 hover:bg-white hover:text-blue-600 rounded-lg transition disabled:opacity-30 disabled:cursor-not-allowed"
                      title="Move up"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                      </svg>
                    </button>
                    <button
                      @click="moveStepDown(index)"
                      :disabled="index === steps.length - 1"
                      class="p-2 text-gray-600 hover:bg-white hover:text-blue-600 rounded-lg transition disabled:opacity-30 disabled:cursor-not-allowed"
                      title="Move down"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </button>
                    <button
                      @click="deleteStep(index)"
                      class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition"
                      title="Delete step"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Step Content -->
              <div class="p-6 space-y-6">
                <!-- Question Text -->
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">Question Text</label>
                  <textarea
                    v-model="step.question_text"
                    rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Enter the question to ask the user..."
                  ></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <!-- Answer Type -->
                  <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Expected Answer Type</label>
                    <select
                      v-model="step.expected_answer_type"
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white"
                    >
                      <option value="text">📝 Text</option>
                      <option value="number">🔢 Number</option>
                      <option value="choice">✅ Multiple Choice</option>
                      <option value="date">📅 Date</option>
                      <option value="time">⏰ Time</option>
                      <option value="phone">📞 Phone Number</option>
                      <option value="email">📧 Email</option>
                      <option value="url">🔗 URL</option>
                      <option value="file">📎 File</option>
                      <option value="location">📍 Location</option>
                      <option value="any">➡️ Any</option>
                    </select>
                  </div>

                  <!-- Flags -->
                  <div class="space-y-3">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Step Flags</label>
                    <label class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                      <input
                        v-model="step.is_start"
                        @change="handleStartChange(step)"
                        type="checkbox"
                        class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                      />
                      <span class="ml-3 text-sm font-medium text-gray-700">Start Step</span>
                    </label>
                    <label class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                      <input
                        v-model="step.is_end"
                        type="checkbox"
                        class="w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500"
                      />
                      <span class="ml-3 text-sm font-medium text-gray-700">End Step</span>
                    </label>
                  </div>
                </div>

                <!-- Multiple Choice Options -->
                <div v-if="step.expected_answer_type === 'choice'" class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-xl border border-blue-100">
                  <div class="flex items-center justify-between mb-4">
                    <label class="text-sm font-semibold text-gray-900">Answer Options</label>
                    <button
                      @click="addAnswer(step)"
                      class="px-4 py-2 bg-white border border-blue-200 text-blue-700 rounded-lg hover:bg-blue-50 transition text-sm font-medium flex items-center gap-2"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                      </svg>
                      Add Option
                    </button>
                  </div>

                  <div class="space-y-3">
                    <div
                      v-for="(answer, aIndex) in step.answers"
                      :key="aIndex"
                      class="flex gap-3 bg-white p-3 rounded-lg shadow-sm border border-gray-200"
                    >
                      <div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-700 rounded-lg flex items-center justify-center font-semibold text-sm">
                        {{ aIndex + 1 }}
                      </div>
                      <input
                        v-model="answer.answer_value"
                        type="text"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                        placeholder="Option value (e.g., 1, Yes)"
                      />
                      <input
                        v-model="answer.answer_label"
                        type="text"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                        placeholder="Option label (optional)"
                      />
                      <button
                        @click="removeAnswer(step, aIndex)"
                        class="flex-shrink-0 px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                      </button>
                    </div>

                    <div v-if="!step.answers || step.answers.length === 0" class="text-center py-8 text-gray-500">
                      No options yet. Click "Add Option" to create choices.
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </TransitionGroup>

          <!-- Empty State -->
          <div v-if="steps.length === 0" class="text-center py-16 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
              </svg>
            </div>
            <p class="text-gray-600 mb-4">No steps yet. Click "Add Step" to create your first step.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Flow List Modal -->
    <Transition name="modal">
      <div
        v-if="showFlowList"
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center p-4 z-50"
        @click.self="showFlowList = false"
      >
        <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[85vh] overflow-hidden shadow-2xl">
          <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6">
            <div class="flex justify-between items-center">
              <h2 class="text-2xl font-bold text-white">Your Flows</h2>
              <button
                @click="createNewFlow"
                class="px-5 py-2.5 bg-white text-blue-600 rounded-lg hover:bg-blue-50 transition-all shadow-sm font-medium flex items-center gap-2"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                New Flow
              </button>
            </div>
          </div>

          <div class="p-6 overflow-y-auto max-h-[calc(85vh-88px)]">
            <div class="space-y-3">
              <button
                v-for="flow in flows"
                :key="flow.id"
                @click="loadFlow(flow.id)"
                class="w-full text-left px-6 py-4 border-2 border-gray-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group"
              >
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <div class="font-semibold text-gray-900 group-hover:text-blue-600 text-lg">{{ flow.name }}</div>
                    <div class="text-sm text-gray-600 mt-1">{{ flow.description || 'No description' }}</div>
                  </div>
                  <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
              </button>

              <div v-if="flows.length === 0" class="text-center py-12 text-gray-500">
                No flows found. Create your first flow!
              </div>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { shallowRef, ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

// Use shallowRef for better performance
const flows = shallowRef([]);
const selectedFlow = ref(null);
const steps = shallowRef([]);
const showFlowList = ref(false);
const saving = ref(false);
let stepCounter = 0;

onMounted(async () => {
  await loadFlows();
});

// Cleanup on unmount
onUnmounted(() => {
  flows.value = [];
  steps.value = [];
  selectedFlow.value = null;
});

async function loadFlows() {
  try {
    const response = await axios.get('/api/flows');
    flows.value = response.data.data;
  } catch (error) {
    console.error('Failed to load flows:', error);
  }
}

async function loadFlow(flowId) {
  try {
    const response = await axios.get(`/api/flows/${flowId}`);
    selectedFlow.value = response.data.data;
    steps.value = (response.data.data.steps || []).map(step => ({
      ...step,
      answers: step.answers || [],
      tempId: stepCounter++
    }));
    showFlowList.value = false;
  } catch (error) {
    console.error('Failed to load flow:', error);
  }
}

async function createNewFlow() {
  const flowName = prompt('Enter flow name:');
  if (!flowName) return;

  try {
    const response = await axios.post('/api/flows', {
      name: flowName,
      status: 'active'
    });
    selectedFlow.value = response.data.data;
    steps.value = [];
    showFlowList.value = false;
    await loadFlows();
  } catch (error) {
    console.error('Failed to create flow:', error);
    alert('Failed to create flow');
  }
}

function addStep() {
  steps.value = [...steps.value, {
    id: null,
    tempId: stepCounter++,
    question_text: '',
    expected_answer_type: 'text',
    is_start: steps.value.length === 0,
    is_end: false,
    answers: []
  }];
}

async function deleteStep(index) {
  if (!confirm('Are you sure you want to delete this step?')) {
    return;
  }

  const step = steps.value[index];

  // If step exists in database, delete it via API
  if (step.id) {
    try {
      await axios.delete(`/api/steps/${step.id}`);
    } catch (error) {
      console.error('Failed to delete step:', error);
      alert('Failed to delete step: ' + (error.response?.data?.message || error.message));
      return;
    }
  }

  // Remove from local array
  steps.value = steps.value.filter((_, i) => i !== index);
}

function moveStepUp(index) {
  if (index > 0) {
    const newSteps = [...steps.value];
    [newSteps[index], newSteps[index - 1]] = [newSteps[index - 1], newSteps[index]];
    steps.value = newSteps;
  }
}

function moveStepDown(index) {
  if (index < steps.value.length - 1) {
    const newSteps = [...steps.value];
    [newSteps[index], newSteps[index + 1]] = [newSteps[index + 1], newSteps[index]];
    steps.value = newSteps;
  }
}

function handleStartChange(step) {
  if (step.is_start) {
    steps.value = steps.value.map(s => ({
      ...s,
      is_start: s === step
    }));
  }
}

function addAnswer(step) {
  if (!step.answers) {
    step.answers = [];
  }
  step.answers.push({ answer_value: '', answer_label: '' });
}

function removeAnswer(step, index) {
  step.answers.splice(index, 1);
}

async function saveFlow() {
  if (!selectedFlow.value) {
    alert('No flow selected');
    return;
  }

  saving.value = true;
  try {
    for (let index = 0; index < steps.value.length; index++) {
      const step = steps.value[index];
      const stepData = {
        question_text: step.question_text || 'Untitled Step',
        expected_answer_type: step.expected_answer_type || 'text',
        is_start: step.is_start || false,
        is_end: step.is_end || false,
        order: index
      };

      if (step.id) {
        await axios.put(`/api/steps/${step.id}`, stepData);
      } else {
        const response = await axios.post(`/api/flows/${selectedFlow.value.id}/steps`, stepData);
        step.id = response.data.data.id;
      }

      if (step.answers && step.answers.length > 0) {
        const validAnswers = step.answers.filter(answer => {
          const value = String(answer.answer_value || '').trim();
          return value !== '';
        });

        if (validAnswers.length > 0) {
          await axios.post(`/api/steps/${step.id}/answers/sync`, {
            answers: validAnswers
          });
        }
      }
    }

    alert('Flow saved successfully!');
  } catch (error) {
    console.error('Failed to save flow:', error);
    alert('Failed to save flow: ' + (error.response?.data?.message || error.message));
  } finally {
    saving.value = false;
  }
}
</script>

<style scoped>
/* Transition animations */
.step-enter-active,
.step-leave-active {
  transition: all 0.3s ease;
}

.step-enter-from {
  opacity: 0;
  transform: translateY(-10px);
}

.step-leave-to {
  opacity: 0;
  transform: translateX(-10px);
}

.modal-enter-active,
.modal-leave-active {
  transition: all 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-from > div,
.modal-leave-to > div {
  transform: scale(0.95);
}
</style>
