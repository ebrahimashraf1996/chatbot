<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class FlowBuilderController extends Controller
{
    /**
     * Display the flow builder page
     */
    public function index(Request $request): Response
    {
        // Determine framework (from session or query parameter)
        $framework = $request->session()->get('preferred_framework', 'vue');

        // Choose version based on query parameter
        // ?version=visual - Heavy visual canvas with all features (high RAM ~3GB)
        // ?version=visual-lite - Lightweight visual canvas (medium RAM ~500MB-1GB)
        // ?version=simple - Basic list view (low RAM ~50MB)
        // ?version=react - React Flow implementation
        // Default: Optimized modern UI (balanced ~100-150MB)

        $version = $request->get('version', 'optimized');

        // Determine component based on framework
        $component = $framework === 'react'
            ? $this->getReactComponent($version)
            : $this->getVueComponent($version);

        return Inertia::render($component);
    }

    /**
     * Get Vue component based on version
     */
    private function getVueComponent(string $version): string
    {
        return match($version) {
            'visual' => 'FlowBuilder',
            'visual-lite' => 'FlowBuilderVisual',
            'simple' => 'FlowBuilderSimple',
            default => 'FlowBuilderOptimized',
        };
    }

    /**
     * Get React component based on version
     */
    private function getReactComponent(string $version): string
    {
        return 'FlowBuilderReact';
    }
}
