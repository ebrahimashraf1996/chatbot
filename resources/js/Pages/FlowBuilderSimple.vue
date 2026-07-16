<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-gray-900">Flow Builder</h1>
            <p v-if="selectedFlow" class="text-sm text-gray-600 mt-1">{{ selectedFlow.name }}</p>
          </div>
          <div class="flex gap-2">
            <button
              @click="saveFlow"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
              :disabled="saving"
            >
              {{ saving ? 'Saving...' : 'Save Flow' }}
            </button>
            <button
              @click="showFlowList = true"
              class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
            >
              Flows
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div v-if="!selectedFlow" class="text-center py-12">
        <p class="text-gray-500 mb-4">No flow selected</p>
        <button
          @click="showFlowList = true"
          class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
        >
          Select or Create Flow
        </button>
      </div>

      <div v-else class="space-y-6">
        <!-- Flow Steps List -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">Flow Steps</h2>
            <button
              @click="addStep"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
            >
              + Add Step
            </button>
          </div>

          <div class="divide-y divide-gray-200">
            <div
              v-for="(step, index) in steps"
              :key="step.id"
              class="p-6 hover:bg-gray-50 transition"
            >
              <div class="flex items-start gap-4">
                <!-- Order Number -->
                <div class="flex-shrink-0">
                  <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center font-semibold">
                    {{ index + 1 }}
                  </div>
                </div>

                <!-- Step Details -->
                <div class="flex-1 space-y-3">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                        Question Text
                      </label>
                      <textarea
                        v-model="step.question_text"
                        rows="2"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Enter the question to ask"
                      ></textarea>
                    </div>

                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                        Expected Answer Type
                      </label>
                      <select
                        v-model="step.expected_answer_type"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                      >
                        <option value="text">Text</option>
                        <option value="number">Number</option>
                        <option value="choice">Multiple Choice</option>
                        <option value="date">Date</option>
                        <option value="time">Time</option>
                        <option value="phone">Phone Number</option>
                        <option value="email">Email</option>
                        <option value="url">URL</option>
                        <option value="file">File</option>
                        <option value="location">Location</option>
                        <option value="any">Any</option>
                      </select>
                    </div>
                  </div>

                  <!-- Multiple Choice Options -->
                  <div v-if="step.expected_answer_type === 'choice'" class="bg-gray-50 p-4 rounded-lg">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Answer Options
                    </label>
                    <div class="space-y-2">
                      <div
                        v-for="(answer, aIndex) in step.answers"
                        :key="aIndex"
                        class="flex gap-2"
                      >
                        <input
                          v-model="answer.answer_value"
                          type="text"
                          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                          placeholder="Option value"
                        />
                        <input
                          v-model="answer.answer_label"
                          type="text"
                          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                          placeholder="Option label (optional)"
                        />
                        <button
                          @click="removeAnswer(step, aIndex)"
                          class="px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100"
                        >
                          Remove
                        </button>
                      </div>
                      <button
                        @click="addAnswer(step)"
                        class="w-full px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm"
                      >
                        + Add Option
                      </button>
                    </div>
                  </div>

                  <!-- Flags -->
                  <div class="flex gap-4">
                    <label class="flex items-center">
                      <input
                        v-model="step.is_start"
                        @change="handleStartChange(step)"
                        type="checkbox"
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                      />
                      <span class="ml-2 text-sm text-gray-700">Start Step</span>
                    </label>

                    <label class="flex items-center">
                      <input
                        v-model="step.is_end"
                        type="checkbox"
                        class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                      />
                      <span class="ml-2 text-sm text-gray-700">End Step</span>
                    </label>
                  </div>
                </div>

                <!-- Actions -->
                <div class="flex-shrink-0 flex flex-col gap-2">
                  <button
                    @click="moveStepUp(index)"
                    :disabled="index === 0"
                    class="p-2 text-gray-600 hover:bg-gray-100 rounded disabled:opacity-50"
                    title="Move up"
                  >
                    ↑
                  </button>
                  <button
                    @click="moveStepDown(index)"
                    :disabled="index === steps.length - 1"
                    class="p-2 text-gray-600 hover:bg-gray-100 rounded disabled:opacity-50"
                    title="Move down"
                  >
                    ↓
                  </button>
                  <button
                    @click="deleteStep(index)"
                    class="p-2 text-red-600 hover:bg-red-50 rounded"
                    title="Delete"
                  >
                    ✕
                  </button>
                </div>
              </div>
            </div>

            <div v-if="steps.length === 0" class="p-12 text-center text-gray-500">
              No steps yet. Click "Add Step" to create your first step.
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Flow List Modal -->
    <div
      v-if="showFlowList"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50"
      @click.self="showFlowList = false"
    >
      <div class="bg-white rounded-lg max-w-2xl w-full max-h-[80vh] overflow-y-auto">
        <div class="p-6">
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">Flows</h2>
            <button
              @click="createNewFlow"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
            >
              New Flow
            </button>
          </div>

          <div class="space-y-2">
            <button
              v-for="flow in flows"
              :key="flow.id"
              @click="loadFlow(flow.id)"
              class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition"
            >
              <div class="font-medium text-gray-900">{{ flow.name }}</div>
              <div class="text-sm text-gray-600 mt-1">{{ flow.description || 'No description' }}</div>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const flows = ref([]);
const selectedFlow = ref(null);
const steps = ref([]);
const showFlowList = ref(false);
const saving = ref(false);

onMounted(async () => {
  await loadFlows();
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
      answers: step.answers || []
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
  steps.value.push({
    id: null,
    question_text: '',
    expected_answer_type: 'text',
    is_start: steps.value.length === 0,
    is_end: false,
    answers: []
  });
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
  steps.value.splice(index, 1);
}

function moveStepUp(index) {
  if (index > 0) {
    const temp = steps.value[index];
    steps.value[index] = steps.value[index - 1];
    steps.value[index - 1] = temp;
  }
}

function moveStepDown(index) {
  if (index < steps.value.length - 1) {
    const temp = steps.value[index];
    steps.value[index] = steps.value[index + 1];
    steps.value[index + 1] = temp;
  }
}

function handleStartChange(step) {
  if (step.is_start) {
    steps.value.forEach(s => {
      if (s !== step) s.is_start = false;
    });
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
        // Filter out empty answers before syncing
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
    alert('Failed to save flow');
  } finally {
    saving.value = false;
  }
}
</script>
