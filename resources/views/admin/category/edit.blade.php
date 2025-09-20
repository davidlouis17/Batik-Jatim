@extends('layouts.admin')

@section('title', 'Edit Category - ' . $category->name)
@section('page-title', 'Edit Category')
@section('page-description', 'Update information for ' . $category->name)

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
        <a href="{{ route('admin.category.index') }}" class="text-sm font-medium text-gray-500 hover:text-primary">Category Management</a>
    </div>
</li>
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <a href="{{ route('admin.category.show', $category) }}" class="text-sm font-medium text-gray-500 hover:text-primary">{{ $category->name }}</a>
    </div>
</li>
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <span class="text-sm font-medium text-gray-500">Edit</span>
    </div>
</li>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <form method="POST" action="{{ route('admin.category.update', $category) }}" class="space-y-8">
        @csrf
        @method('PUT')
        
        <!-- Category Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-primary to-blue-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-tags text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Category Information</h3>
                    <p class="text-sm text-gray-600">Update the details of your category</p>
                </div>
            </div>
            
            <div class="space-y-6">
                <!-- Category Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Category Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $category->name) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('name') border-red-500 @enderror"
                           placeholder="e.g., Batik Madura, Batik Solo, Batik Pekalongan"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Choose a descriptive name for your category</p>
                </div>
                
                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('description') border-red-500 @enderror"
                              placeholder="Describe the characteristics and features of this category...">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Provide a detailed description to help users understand this category</p>
                </div>
            </div>
        </div>
        
        <!-- Category Preview -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-eye text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Category Preview</h3>
                    <p class="text-sm text-gray-600">How your category will appear to users</p>
                </div>
            </div>
            
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-primary to-blue-600 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-tags text-white text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <h4 id="previewName" class="text-lg font-semibold text-gray-900">{{ $category->name }}</h4>
                        <p id="previewDescription" class="text-sm text-gray-600 mt-1">{{ $category->description ?: 'Category description will appear here...' }}</p>
                        <div class="flex items-center mt-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>
                                Active
                            </span>
                            <span class="ml-2 text-xs text-gray-500">{{ $category->batiks->count() }} products</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-4 pt-6">
            <a href="{{ route('admin.category.show', $category) }}" 
               class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                <i class="fas fa-save mr-2"></i>
                Update Category
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Auto-update preview
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const descriptionInput = document.getElementById('description');
        const previewName = document.getElementById('previewName');
        const previewDescription = document.getElementById('previewDescription');
        
        nameInput.addEventListener('input', function() {
            const value = this.value || 'Category Name';
            previewName.textContent = value;
        });
        
        descriptionInput.addEventListener('input', function() {
            const value = this.value || 'Category description will appear here...';
            previewDescription.textContent = value;
        });
        
        // Auto-generate slug from name
        nameInput.addEventListener('input', function() {
            const name = this.value;
            const slug = name.toLowerCase()
                .replace(/[^a-z0-9 -]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim('-');
            
            console.log('Generated slug:', slug);
        });
    });
</script>
@endsection
