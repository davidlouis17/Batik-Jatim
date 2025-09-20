@extends('layouts.admin')

@section('title', 'View Batik - ' . $batik->name)
@section('page-title', 'View Batik')
@section('page-description', 'Detailed information about ' . $batik->name)

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-500 hover:text-primary">Dashboard</a>
    </div>
</li>
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <a href="{{ route('admin.batik.index') }}" class="text-sm font-medium text-gray-500 hover:text-primary">Batik Management</a>
    </div>
</li>
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <span class="text-sm font-medium text-gray-500">{{ $batik->name }}</span>
    </div>
</li>
@endsection

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 space-y-4 sm:space-y-0">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $batik->name }}</h2>
            <p class="text-gray-600 mt-1">{{ $batik->origin }} • {{ $batik->category->name ?? 'No Category' }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.batik.edit', $batik) }}" 
               class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit Batik
            </a>
            <a href="{{ route('admin.batik.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to List
            </a>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-info-circle text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                        <p class="text-sm text-gray-600">Essential details about this batik</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Batik Name</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $batik->name }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Origin</label>
                        <p class="text-lg text-gray-900">{{ $batik->origin ?? 'Not specified' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            {{ $batik->category->name ?? 'No Category' }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Active
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Philosophy -->
            @if($batik->philosophy)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-lightbulb text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Philosophy & Meaning</h3>
                        <p class="text-sm text-gray-600">The story behind this batik</p>
                    </div>
                </div>
                
                <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed">{{ $batik->philosophy }}</p>
                </div>
            </div>
            @endif
            
            <!-- E-commerce & Social Links -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-shopping-cart text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">E-commerce & Social Links</h3>
                        <p class="text-sm text-gray-600">Online presence and shopping links</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($batik->link_ecommerce)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">E-commerce Link</label>
                        <a href="{{ $batik->link_ecommerce }}" target="_blank" 
                           class="inline-flex items-center text-primary hover:text-blue-700">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            Visit Store
                        </a>
                    </div>
                    @endif
                    
                    @if($batik->website)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                        <a href="{{ $batik->website }}" target="_blank" 
                           class="inline-flex items-center text-primary hover:text-blue-700">
                            <i class="fas fa-globe mr-2"></i>
                            Visit Website
                        </a>
                    </div>
                    @endif
                    
                    @if($batik->instagram)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                        <a href="https://instagram.com/{{ str_replace('@', '', $batik->instagram) }}" target="_blank" 
                           class="inline-flex items-center text-pink-600 hover:text-pink-700">
                            <i class="fab fa-instagram mr-2"></i>
                            {{ $batik->instagram }}
                        </a>
                    </div>
                    @endif
                    
                    @if($batik->facebook)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                        <a href="https://facebook.com/{{ $batik->facebook }}" target="_blank" 
                           class="inline-flex items-center text-blue-600 hover:text-blue-700">
                            <i class="fab fa-facebook mr-2"></i>
                            {{ $batik->facebook }}
                        </a>
                    </div>
                    @endif
                    
                    @if($batik->tiktok)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">TikTok</label>
                        <a href="https://tiktok.com/@{{ str_replace('@', '', $batik->tiktok) }}" target="_blank" 
                           class="inline-flex items-center text-gray-800 hover:text-gray-900">
                            <i class="fab fa-tiktok mr-2"></i>
                            {{ $batik->tiktok }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Product Image -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Image</h3>
                @if($batik->image)
                    <div class="aspect-square rounded-lg overflow-hidden bg-gray-100">
                        <img src="{{ Storage::url($batik->image) }}" 
                             alt="{{ $batik->name }}" 
                             class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="aspect-square rounded-lg bg-gray-100 flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-image text-4xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-500">No image available</p>
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Product Stats -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Statistics</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Created</span>
                        <span class="text-sm font-medium text-gray-900">{{ $batik->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Last Updated</span>
                        <span class="text-sm font-medium text-gray-900">{{ $batik->updated_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Views</span>
                        <span class="text-sm font-medium text-gray-900">0</span>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.batik.edit', $batik) }}" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors duration-200">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Product
                    </a>
                    <a href="{{ route('batik.show', $batik) }}" target="_blank"
                       class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        View Public Page
                    </a>
                    <form method="POST" action="{{ route('admin.batik.destroy', $batik) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this batik?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                            <i class="fas fa-trash mr-2"></i>
                            Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
