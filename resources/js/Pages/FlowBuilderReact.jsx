import React, { useState, useCallback, useEffect } from 'react';
import {
    ReactFlow,
    MiniMap,
    Controls,
    Background,
    useNodesState,
    useEdgesState,
    addEdge,
    BackgroundVariant,
} from '@xyflow/react';
import '@xyflow/react/dist/style.css';
import axios from 'axios';

// Custom Node Component
const CustomNode = ({ data }) => {
    const getNodeStyles = (stepType) => {
        const baseStyles = "px-4 py-3 rounded-lg shadow-lg border-2 min-w-[200px]";

        switch(stepType) {
            case 'question':
                return `${baseStyles} bg-blue-50 border-blue-400`;
            case 'action':
                return `${baseStyles} bg-green-50 border-green-400`;
            case 'end':
                return `${baseStyles} bg-red-50 border-red-400`;
            default:
                return `${baseStyles} bg-gray-50 border-gray-400`;
        }
    };

    return (
        <div className={getNodeStyles(data.stepType)}>
            <div className="font-medium text-gray-900 mb-1">{data.label}</div>
            <div className="text-xs text-gray-600">
                {data.description || 'No description'}
            </div>

            {data.stepType === 'question' && (
                <div className="mt-2 text-xs">
                    <span className="inline-block px-2 py-1 bg-blue-100 text-blue-700 rounded">
                        {data.expectedAnswerType || 'text'}
                    </span>
                </div>
            )}
        </div>
    );
};

const nodeTypes = {
    custom: CustomNode,
};

export default function FlowBuilderReact() {
    // State management
    const [nodes, setNodes, onNodesChange] = useNodesState([]);
    const [edges, setEdges, onEdgesChange] = useEdgesState([]);
    const [flows, setFlows] = useState([]);
    const [selectedFlow, setSelectedFlow] = useState(null);
    const [selectedNode, setSelectedNode] = useState(null);
    const [showFlowList, setShowFlowList] = useState(false);
    const [saving, setSaving] = useState(false);
    let nodeIdCounter = 0;

    // Load flows on mount
    useEffect(() => {
        loadFlows();
    }, []);

    const loadFlows = async () => {
        try {
            const response = await axios.get('/api/flows');
            setFlows(response.data.data);
        } catch (error) {
            console.error('Failed to load flows:', error);
        }
    };

    const loadFlow = async (flowId) => {
        try {
            const response = await axios.get(`/api/flows/${flowId}`);
            setSelectedFlow(response.data.data);
            setShowFlowList(false);

            const steps = response.data.data.steps || [];
            setNodes(convertStepsToNodes(steps));
            setEdges(convertStepsToEdges(steps));
        } catch (error) {
            console.error('Failed to load flow:', error);
        }
    };

    const convertStepsToNodes = (steps) => {
        return steps.map((step, index) => ({
            id: step.id.toString(),
            type: 'custom',
            position: {
                x: 100 + (index * 250),
                y: 100 + (Math.floor(index / 3) * 150)
            },
            data: {
                label: step.question_text || 'Untitled Step',
                stepType: step.step_type || 'question',
                questionText: step.question_text,
                expectedAnswerType: step.expected_answer_type,
                isStart: step.is_start,
                isEnd: step.is_end,
                answers: step.answers || [],
                actions: step.actions || [],
                dbId: step.id,
            },
        }));
    };

    const convertStepsToEdges = (steps) => {
        const edgeList = [];
        steps.forEach(step => {
            if (step.next_step_id) {
                edgeList.push({
                    id: `e${step.id}-${step.next_step_id}`,
                    source: step.id.toString(),
                    target: step.next_step_id.toString(),
                    animated: true,
                });
            }

            if (step.answers) {
                step.answers.forEach(answer => {
                    if (answer.next_step_id) {
                        edgeList.push({
                            id: `e${step.id}-${answer.next_step_id}-${answer.id}`,
                            source: step.id.toString(),
                            target: answer.next_step_id.toString(),
                            label: answer.answer_value,
                            animated: true,
                        });
                    }
                });
            }
        });
        return edgeList;
    };

    const createNewFlow = async () => {
        const flowName = prompt('Enter flow name:');
        if (!flowName) return;

        try {
            const response = await axios.post('/api/flows', {
                name: flowName,
                status: 'active',
            });
            setSelectedFlow(response.data.data);
            setShowFlowList(false);
            setNodes([]);
            setEdges([]);
            await loadFlows();
        } catch (error) {
            console.error('Failed to create flow:', error);
            alert('Failed to create flow');
        }
    };

    const addNode = (type) => {
        if (!selectedFlow) {
            alert('Please select or create a flow first');
            setShowFlowList(true);
            return;
        }

        const newNode = {
            id: `node-${nodeIdCounter++}`,
            type: 'custom',
            position: {
                x: Math.random() * 400 + 100,
                y: Math.random() * 300 + 100
            },
            data: {
                label: `${type.charAt(0).toUpperCase() + type.slice(1)} Step`,
                stepType: type,
                questionText: '',
                expectedAnswerType: 'text',
                isStart: false,
                isEnd: type === 'end',
                answers: [],
                actions: [],
            },
        };

        setNodes((nds) => nds.concat(newNode));
    };

    const onConnect = useCallback(
        (params) => setEdges((eds) => addEdge({ ...params, animated: true }, eds)),
        [setEdges]
    );

    const onNodeClick = useCallback((event, node) => {
        setSelectedNode(node);
    }, []);

    const deleteNode = () => {
        if (selectedNode) {
            setNodes((nds) => nds.filter((node) => node.id !== selectedNode.id));
            setSelectedNode(null);
        }
    };

    const updateNodeData = (field, value) => {
        if (!selectedNode) return;

        setNodes((nds) =>
            nds.map((node) => {
                if (node.id === selectedNode.id) {
                    return {
                        ...node,
                        data: {
                            ...node.data,
                            [field]: value,
                        },
                    };
                }
                return node;
            })
        );

        // Update local selectedNode state
        setSelectedNode((prev) => ({
            ...prev,
            data: {
                ...prev.data,
                [field]: value,
            },
        }));
    };

    const addAnswer = () => {
        if (!selectedNode) return;

        const newAnswers = [...(selectedNode.data.answers || []), { answer_value: '', answer_label: '' }];
        updateNodeData('answers', newAnswers);
    };

    const removeAnswer = (index) => {
        if (!selectedNode) return;

        const newAnswers = [...selectedNode.data.answers];
        newAnswers.splice(index, 1);
        updateNodeData('answers', newAnswers);
    };

    const updateAnswer = (index, field, value) => {
        if (!selectedNode) return;

        const newAnswers = [...selectedNode.data.answers];
        newAnswers[index] = {
            ...newAnswers[index],
            [field]: value
        };
        updateNodeData('answers', newAnswers);
    };

    const saveFlow = async () => {
        if (!selectedFlow) {
            alert('No flow selected');
            return;
        }

        setSaving(true);
        try {
            for (const node of nodes) {
                const stepData = {
                    question_text: node.data.questionText || node.data.label,
                    expected_answer_type: node.data.expectedAnswerType || 'text',
                    is_start: node.data.isStart || false,
                    is_end: node.data.isEnd || false,
                    step_type: node.data.stepType || 'question',
                };

                if (node.data.dbId) {
                    await axios.put(`/api/steps/${node.data.dbId}`, stepData);
                } else {
                    const response = await axios.post(
                        `/api/flows/${selectedFlow.id}/steps`,
                        stepData
                    );
                    node.data.dbId = response.data.data.id;
                }

                if (node.data.answers && node.data.answers.length > 0) {
                    await axios.post(`/api/steps/${node.data.dbId}/answers/sync`, {
                        answers: node.data.answers,
                    });
                }
            }

            alert('Flow saved successfully!');
        } catch (error) {
            console.error('Failed to save flow:', error);
            alert('Failed to save flow');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="min-h-screen bg-gray-50">
            {/* Header */}
            <header className="bg-white shadow">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div className="flex items-center justify-between">
                        <div>
                            <h1 className="text-2xl font-bold text-gray-900">
                                Flow Builder (React)
                            </h1>
                            {selectedFlow && (
                                <p className="text-sm text-gray-600 mt-1">
                                    {selectedFlow.name}
                                </p>
                            )}
                        </div>
                        <div className="flex gap-2">
                            <button
                                onClick={saveFlow}
                                disabled={saving}
                                className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50"
                            >
                                {saving ? 'Saving...' : 'Save Flow'}
                            </button>
                            <button
                                onClick={() => setShowFlowList(true)}
                                className="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
                            >
                                Flows
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            {/* Main Content */}
            <div className="flex h-[calc(100vh-88px)]">
                {/* Sidebar - Node Palette */}
                <aside className="w-64 bg-white border-r border-gray-200 p-4 overflow-y-auto">
                    <h3 className="font-semibold text-gray-900 mb-4">Add Step</h3>

                    <div className="space-y-2">
                        <button
                            onClick={() => addNode('question')}
                            className="w-full text-left px-4 py-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition border border-blue-200"
                        >
                            <div className="font-medium">Question Step</div>
                            <div className="text-xs text-blue-600 mt-1">Ask user a question</div>
                        </button>

                        <button
                            onClick={() => addNode('action')}
                            className="w-full text-left px-4 py-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition border border-green-200"
                        >
                            <div className="font-medium">Action Step</div>
                            <div className="text-xs text-green-600 mt-1">Perform an action</div>
                        </button>

                        <button
                            onClick={() => addNode('end')}
                            className="w-full text-left px-4 py-3 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition border border-red-200"
                        >
                            <div className="font-medium">End Step</div>
                            <div className="text-xs text-red-600 mt-1">End conversation</div>
                        </button>
                    </div>

                    <div className="mt-6 pt-6 border-t">
                        <h3 className="font-semibold text-gray-900 mb-2">Selected Step</h3>
                        {selectedNode ? (
                            <div className="text-sm">
                                <p className="text-gray-600">{selectedNode.data.label}</p>
                                <button
                                    onClick={deleteNode}
                                    className="mt-2 w-full px-3 py-2 bg-red-50 text-red-700 rounded hover:bg-red-100 transition text-sm"
                                >
                                    Delete Step
                                </button>
                            </div>
                        ) : (
                            <p className="text-sm text-gray-500">No step selected</p>
                        )}
                    </div>
                </aside>

                {/* Flow Canvas */}
                <div className="flex-1 relative">
                    <ReactFlow
                        nodes={nodes}
                        edges={edges}
                        onNodesChange={onNodesChange}
                        onEdgesChange={onEdgesChange}
                        onConnect={onConnect}
                        onNodeClick={onNodeClick}
                        nodeTypes={nodeTypes}
                        fitView
                        attributionPosition="bottom-left"
                    >
                        <Background variant={BackgroundVariant.Dots} gap={16} color="#aaa" />
                        <Controls />
                        <MiniMap />
                    </ReactFlow>
                </div>

                {/* Properties Panel */}
                {selectedNode && (
                    <aside className="w-80 bg-white border-l border-gray-200 p-4 overflow-y-auto">
                        <h3 className="font-semibold text-gray-900 mb-4">Step Properties</h3>

                        <div className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Step Name
                                </label>
                                <input
                                    type="text"
                                    value={selectedNode.data.label}
                                    onChange={(e) => updateNodeData('label', e.target.value)}
                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Enter step name"
                                />
                            </div>

                            {selectedNode.data.stepType === 'question' && (
                                <>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-1">
                                            Question Text
                                        </label>
                                        <textarea
                                            rows="3"
                                            value={selectedNode.data.questionText || ''}
                                            onChange={(e) =>
                                                updateNodeData('questionText', e.target.value)
                                            }
                                            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                            placeholder="Enter the question to ask"
                                        />
                                    </div>

                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-1">
                                            Expected Answer Type
                                        </label>
                                        <select
                                            value={selectedNode.data.expectedAnswerType}
                                            onChange={(e) =>
                                                updateNodeData('expectedAnswerType', e.target.value)
                                            }
                                            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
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

                                    {selectedNode.data.expectedAnswerType === 'choice' && (
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                                Answer Options
                                            </label>
                                            <div className="space-y-2">
                                                {(selectedNode.data.answers || []).map((answer, index) => (
                                                    <div key={index} className="flex gap-2">
                                                        <input
                                                            type="text"
                                                            value={answer.answer_value || ''}
                                                            onChange={(e) =>
                                                                updateAnswer(index, 'answer_value', e.target.value)
                                                            }
                                                            className="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                                            placeholder="Option value"
                                                        />
                                                        <button
                                                            onClick={() => removeAnswer(index)}
                                                            className="px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100"
                                                        >
                                                            ×
                                                        </button>
                                                    </div>
                                                ))}
                                                <button
                                                    onClick={addAnswer}
                                                    className="w-full px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm"
                                                >
                                                    + Add Option
                                                </button>
                                            </div>
                                        </div>
                                    )}
                                </>
                            )}

                            {selectedNode.data.stepType === 'action' && (
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Action Type
                                    </label>
                                    <select
                                        value={selectedNode.data.actionType || 'set_variable'}
                                        onChange={(e) =>
                                            updateNodeData('actionType', e.target.value)
                                        }
                                        className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    >
                                        <option value="set_variable">Set Variable</option>
                                        <option value="api_call">API Call</option>
                                        <option value="send_email">Send Email</option>
                                        <option value="send_sms">Send SMS</option>
                                    </select>
                                </div>
                            )}

                            <div>
                                <label className="flex items-center">
                                    <input
                                        type="checkbox"
                                        checked={selectedNode.data.isStart || false}
                                        onChange={(e) =>
                                            updateNodeData('isStart', e.target.checked)
                                        }
                                        className="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    />
                                    <span className="ml-2 text-sm text-gray-700">Start Step</span>
                                </label>
                            </div>

                            <div>
                                <label className="flex items-center">
                                    <input
                                        type="checkbox"
                                        checked={selectedNode.data.isEnd || false}
                                        onChange={(e) =>
                                            updateNodeData('isEnd', e.target.checked)
                                        }
                                        className="rounded border-gray-300 text-red-600 focus:ring-red-500"
                                    />
                                    <span className="ml-2 text-sm text-gray-700">End Step</span>
                                </label>
                            </div>
                        </div>
                    </aside>
                )}
            </div>

            {/* Flow List Modal */}
            {showFlowList && (
                <div
                    className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50"
                    onClick={() => setShowFlowList(false)}
                >
                    <div
                        className="bg-white rounded-lg max-w-2xl w-full max-h-[80vh] overflow-y-auto"
                        onClick={(e) => e.stopPropagation()}
                    >
                        <div className="p-6">
                            <div className="flex justify-between items-center mb-4">
                                <h2 className="text-xl font-bold text-gray-900">Flows</h2>
                                <button
                                    onClick={createNewFlow}
                                    className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                                >
                                    New Flow
                                </button>
                            </div>

                            <div className="space-y-2">
                                {flows.map((flow) => (
                                    <button
                                        key={flow.id}
                                        onClick={() => loadFlow(flow.id)}
                                        className="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition"
                                    >
                                        <div className="font-medium text-gray-900">{flow.name}</div>
                                        <div className="text-sm text-gray-600 mt-1">
                                            {flow.description || 'No description'}
                                        </div>
                                    </button>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
