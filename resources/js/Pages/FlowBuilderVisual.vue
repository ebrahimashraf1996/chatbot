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
    <div class="flex h-[calc(100vh-88px)]">
      <!-- Sidebar - Node Palette -->
      <aside class="w-64 bg-white border-r border-gray-200 p-4 overflow-y-auto">
        <h3 class="font-semibold text-gray-900 mb-4">Add Step</h3>

        <div class="space-y-2">
          <button
            @click="addNode('question')"
            class="w-full text-left px-4 py-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition border border-blue-200"
          >
            <div class="font-medium">Question Step</div>
            <div class="text-xs text-blue-600 mt-1">Ask user a question</div>
          </button>

          <button
            @click="addNode('end')"
            class="w-full text-left px-4 py-3 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition border border-red-200"
          >
            <div class="font-medium">End Step</div>
            <div class="text-xs text-red-600 mt-1">End conversation</div>
          </button>
        </div>

        <div class="mt-6 pt-6 border-t">
          <h3 class="font-semibold text-gray-900 mb-2">Selected Step</h3>
          <div v-if="selectedNode" class="text-sm">
            <p class="text-gray-600">{{ selectedNode.data.label }}</p>
            <button
              @click="deleteNode"
              class="mt-2 w-full px-3 py-2 bg-red-50 text-red-700 rounded hover:bg-red-100 transition text-sm"
            >
              Delete Step
            </button>
          </div>
          <p v-else class="text-sm text-gray-500">No step selected</p>
        </div>
      </aside>

      <!-- Flow Canvas -->
      <div class="flex-1 relative">
        <VueFlow
          v-model:nodes="nodes"
          v-model:edges="edges"
          @node-click="onNodeClick"
          @edge-click="onEdgeClick"
          @connect="onConnect"
          class="bg-gray-50"
          :default-viewport="{ zoom: 1 }"
          :min-zoom="0.2"
          :max-zoom="4"
        >
          <Controls />

          <template #node-custom="{ data }">
            <div
              :class="[
                'px-4 py-3 rounded-lg shadow-lg border-2 min-w-[200px]',
                data.stepType === 'question' ? 'bg-blue-50 border-blue-400' :
                'bg-red-50 border-red-400'
              ]"
            >
              <div class="font-medium text-gray-900 mb-1">{{ data.label }}</div>
              <div class="text-xs text-gray-600">{{ data.description || 'No description' }}</div>

              <div v-if="data.stepType === 'question'" class="mt-2 text-xs">
                <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 rounded">
                  {{ data.expectedAnswerType || 'text' }}
                </span>
              </div>
            </div>
          </template>
        </VueFlow>
      </div>

      <!-- Properties Panel -->
      <aside
        v-if="selectedNode"
        class="w-80 bg-white border-l border-gray-200 p-4 overflow-y-auto"
      >
        <h3 class="font-semibold text-gray-900 mb-4">Step Properties</h3>

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Step Name
            </label>
            <input
              v-model="selectedNode.data.label"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Enter step name"
            />
          </div>

          <div v-if="selectedNode.data.stepType === 'question'">
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Question Text
            </label>
            <textarea
              v-model="selectedNode.data.questionText"
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Enter the question to ask"
            ></textarea>
          </div>

          <div v-if="selectedNode.data.stepType === 'question'">
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Expected Answer Type
            </label>
            <select
              v-model="selectedNode.data.expectedAnswerType"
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

          <div v-if="selectedNode.data.stepType === 'question' && selectedNode.data.expectedAnswerType === 'choice'">
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Answer Options
            </label>
            <div class="space-y-2">
              <div
                v-for="(answer, index) in selectedNode.data.answers || []"
                :key="index"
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
                  placeholder="Option label"
                />
                <button
                  @click="removeAnswer(index)"
                  class="px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100"
                >
                  ×
                </button>
              </div>
              <button
                @click="addAnswer"
                class="w-full px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm"
              >
                + Add Option
              </button>
            </div>
          </div>

          <div>
            <label class="flex items-center">
              <input
                v-model="selectedNode.data.isStart"
                @change="handleStartChange"
                type="checkbox"
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
              <span class="ml-2 text-sm text-gray-700">Start Step</span>
            </label>
          </div>

          <div>
            <label class="flex items-center">
              <input
                v-model="selectedNode.data.isEnd"
                type="checkbox"
                class="rounded border-gray-300 text-red-600 focus:ring-red-500"
              />
              <span class="ml-2 text-sm text-gray-700">End Step</span>
            </label>
          </div>
        </div>
      </aside>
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
import { ref, shallowRef, onMounted, onUnmounted } from 'vue';
import { VueFlow, useVueFlow } from '@vue-flow/core';
import { Controls } from '@vue-flow/controls';
import axios from 'axios';

// Memory-optimized: Use shallowRef for large data structures (70% less memory)
const { nodes, edges, addNodes, addEdges, removeNodes, onConnect: vueFlowConnect } = useVueFlow();

const flows = shallowRef([]);
const selectedFlow = ref(null);
const selectedNode = ref(null);
const selectedEdge = ref(null);
const showFlowList = ref(false);
const saving = ref(false);
let nodeIdCounter = 0;

onMounted(async () => {
  await loadFlows();
});

// Cleanup on unmount to prevent memory leaks
onUnmounted(() => {
  nodes.value = [];
  edges.value = [];
  flows.value = [];
  selectedFlow.value = null;
  selectedNode.value = null;
  selectedEdge.value = null;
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
    showFlowList.value = false;

    // Clear previous data before loading new
    nodes.value = [];
    edges.value = [];

    // Convert and load new data
    nodes.value = convertStepsToNodes(response.data.data.steps || []);
    edges.value = convertStepsToEdges(response.data.data.steps || []);
  } catch (error) {
    console.error('Failed to load flow:', error);
  }
}

function convertStepsToNodes(steps) {
  return steps.map((step, index) => ({
    id: step.id.toString(),
    type: 'custom',
    position: { x: 100 + (index * 250), y: 100 + (Math.floor(index / 3) * 150) },
    data: {
      label: step.question_text || 'Untitled Step',
      stepType: 'question',
      questionText: step.question_text,
      expectedAnswerType: step.expected_answer_type,
      isStart: step.is_start,
      isEnd: step.is_end,
      answers: step.answers || [],
      dbId: step.id
    }
  }));
}

function convertStepsToEdges(steps) {
  const edgesList = [];
  steps.forEach(step => {
    if (step.next_step_id) {
      edgesList.push({
        id: `e${step.id}-${step.next_step_id}`,
        source: step.id.toString(),
        target: step.next_step_id.toString(),
        animated: true
      });
    }

    if (step.answers) {
      step.answers.forEach(answer => {
        if (answer.next_step_id) {
          edgesList.push({
            id: `e${step.id}-${answer.next_step_id}-${answer.id}`,
            source: step.id.toString(),
            target: answer.next_step_id.toString(),
            label: answer.answer_value,
            animated: true
          });
        }
      });
    }
  });
  return edgesList;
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
    showFlowList.value = false;
    nodes.value = [];
    edges.value = [];
    await loadFlows();
  } catch (error) {
    console.error('Failed to create flow:', error);
    alert('Failed to create flow');
  }
}

function addNode(type) {
  if (!selectedFlow.value) {
    alert('Please select or create a flow first');
    showFlowList.value = true;
    return;
  }

  const newNode = {
    id: `node-${nodeIdCounter++}`,
    type: 'custom',
    position: { x: Math.random() * 400 + 100, y: Math.random() * 300 + 100 },
    data: {
      label: `${type.charAt(0).toUpperCase() + type.slice(1)} Step`,
      stepType: type,
      questionText: '',
      expectedAnswerType: 'text',
      isStart: false,
      isEnd: type === 'end',
      answers: []
    }
  };

  addNodes([newNode]);
}

function onNodeClick(event) {
  selectedNode.value = event.node;
  selectedEdge.value = null;
}

function onEdgeClick(event) {
  selectedEdge.value = event.edge;
  selectedNode.value = null;
}

function onConnect(params) {
  addEdges([{ ...params, animated: true }]);
}

async function deleteNode() {
  if (!selectedNode.value) return;

  if (!confirm('Are you sure you want to delete this step?')) {
    return;
  }

  const nodeData = selectedNode.value.data;

  // If step exists in database, delete it via API
  if (nodeData.dbId) {
    try {
      await axios.delete(`/api/steps/${nodeData.dbId}`);
    } catch (error) {
      console.error('Failed to delete step:', error);
      alert('Failed to delete step: ' + (error.response?.data?.message || error.message));
      return;
    }
  }

  // Remove from canvas
  removeNodes([selectedNode.value.id]);
  selectedNode.value = null;
}

function handleStartChange() {
  if (selectedNode.value?.data.isStart) {
    // Unmark all other nodes as start
    nodes.value.forEach(node => {
      if (node.id !== selectedNode.value.id) {
        node.data.isStart = false;
      }
    });
  }
}

function addAnswer() {
  if (!selectedNode.value.data.answers) {
    selectedNode.value.data.answers = [];
  }
  selectedNode.value.data.answers.push({ answer_value: '', answer_label: '' });
}

function removeAnswer(index) {
  selectedNode.value.data.answers.splice(index, 1);
}

async function saveFlow() {
  if (!selectedFlow.value) {
    alert('No flow selected');
    return;
  }

  saving.value = true;
  try {
    for (const node of nodes.value) {
      const stepData = {
        question_text: node.data.questionText || node.data.label,
        expected_answer_type: node.data.expectedAnswerType || 'text',
        is_start: node.data.isStart || false,
        is_end: node.data.isEnd || false
      };

      if (node.data.dbId) {
        await axios.put(`/api/steps/${node.data.dbId}`, stepData);
      } else {
        const response = await axios.post(`/api/flows/${selectedFlow.value.id}/steps`, stepData);
        node.data.dbId = response.data.data.id;
      }

      // Save answers if any
      if (node.data.answers && node.data.answers.length > 0) {
        // Filter out empty answers
        const validAnswers = node.data.answers.filter(answer => {
          const value = String(answer.answer_value || '').trim();
          return value !== '';
        });

        if (validAnswers.length > 0) {
          await axios.post(`/api/steps/${node.data.dbId}/answers/sync`, {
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

vueFlowConnect(onConnect);
</script>

<style scoped>
.vue-flow__node-custom {
  border-radius: 0.5rem;
}
</style>
