@extends('layouts.admin')

@section('title', 'Edit Batik - ' . $batik->name)
@section('page-title', 'Edit Batik')
@section('page-description', 'Update information for ' . $batik->name)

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
        <a href="{{ route('admin.batik.show', $batik) }}" class="text-sm font-medium text-gray-500 hover:text-primary">{{ $batik->name }}</a>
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
<div class="max-w-4xl mx-auto">
    <form method="POST" action="{{ route('admin.batik.update', $batik) }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-info-circle text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                    <p class="text-sm text-gray-600">Essential details about your batik product</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Batik Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $batik->name) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('name') border-red-500 @enderror"
                           placeholder="Enter batik name"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Origin -->
                <div>
                    <label for="origin" class="block text-sm font-medium text-gray-700 mb-2">Origin</label>
                    <input type="text" 
                           id="origin" 
                           name="origin" 
                           value="{{ old('origin', $batik->origin) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('origin') border-red-500 @enderror"
                           placeholder="e.g., Surabaya, Madura">
                    @error('origin')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select id="category_id" 
                            name="category_id" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('category_id') border-red-500 @enderror"
                            required>
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $batik->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Philosophy -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-lightbulb text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Philosophy & Description</h3>
                    <p class="text-sm text-gray-600">The meaning and story behind this batik</p>
                </div>
            </div>
            
            <div>
                <label for="philosophy" class="block text-sm font-medium text-gray-700 mb-2">Philosophy</label>
                <textarea id="philosophy" 
                          name="philosophy" 
                          rows="4"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('philosophy') border-red-500 @enderror"
                          placeholder="Describe the philosophy and meaning behind this batik...">{{ old('philosophy', $batik->philosophy) }}</textarea>
                @error('philosophy')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <!-- Image Upload -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-image text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Product Image</h3>
                    <p class="text-sm text-gray-600">Upload a high-quality image of your batik</p>
                </div>
            </div>
            
            <div class="space-y-4">
                <!-- Current Image -->
                @if($batik->image)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                    <div class="w-32 h-32 border border-gray-300 rounded-lg overflow-hidden">
                        <img src="{{ Storage::url($batik->image) }}" alt="{{ $batik->name }}" class="w-full h-full object-cover">
                    </div>
                </div>
                @endif
                
                <!-- File Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $batik->image ? 'Replace Image' : 'Upload Image' }}
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-primary transition-colors duration-200">
                        <div class="space-y-1 text-center">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                            <div class="flex text-sm text-gray-600">
                                <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                                    <span>Upload a file</span>
                                    <input id="image" 
                                           name="image" 
                                           type="file" 
                                           class="sr-only"
                                           accept="image/*"
                                           onchange="previewImage(this)">
                                </label>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Image Preview -->
                <div id="imagePreview" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">New Image Preview</label>
                    <div class="w-32 h-32 border border-gray-300 rounded-lg overflow-hidden">
                        <img id="previewImg" src="" alt="Preview" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- E-commerce & Social Links -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-shopping-cart text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">E-commerce & Social Links</h3>
                    <p class="text-sm text-gray-600">Connect your batik to online platforms</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- E-commerce Link -->
                <div>
                    <label for="link_ecommerce" class="block text-sm font-medium text-gray-700 mb-2">E-commerce Link</label>
                    <input type="url" 
                           id="link_ecommerce" 
                           name="link_ecommerce" 
                           value="{{ old('link_ecommerce', $batik->link_ecommerce) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('link_ecommerce') border-red-500 @enderror"
                           placeholder="https://shopee.co.id/...">
                    @error('link_ecommerce')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Website -->
                <div>
                    <label for="website" class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                    <input type="url" 
                           id="website" 
                           name="website" 
                           value="{{ old('website', $batik->website) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('website') border-red-500 @enderror"
                           placeholder="https://yourwebsite.com">
                    @error('website')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Instagram -->
                <div>
                    <label for="instagram" class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fab fa-instagram text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="instagram" 
                               name="instagram" 
                               value="{{ old('instagram', $batik->instagram) }}"
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('instagram') border-red-500 @enderror"
                               placeholder="@username">
                    </div>
                    @error('instagram')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Facebook -->
                <div>
                    <label for="facebook" class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fab fa-facebook text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="facebook" 
                               name="facebook" 
                               value="{{ old('facebook', $batik->facebook) }}"
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('facebook') border-red-500 @enderror"
                               placeholder="facebook.com/username">
                    </div>
                    @error('facebook')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- TikTok -->
                <div class="md:col-span-2">
                    <label for="tiktok" class="block text-sm font-medium text-gray-700 mb-2">TikTok</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fab fa-tiktok text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="tiktok" 
                               name="tiktok" 
                               value="{{ old('tiktok', $batik->tiktok) }}"
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('tiktok') border-red-500 @enderror"
                               placeholder="@username">
                    </div>
                    @error('tiktok')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-4 pt-6">
            <a href="{{ route('admin.batik.show', $batik) }}" 
               class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                <i class="fas fa-save mr-2"></i>
                Update Batik
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.classList.remove('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.classList.add('hidden');
        }
    }
    
    // Auto-generate slug from name
    document.getElementById('name').addEventListener('input', function() {
        const name = this.value;
        const slug = name.toLowerCase()
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        
        console.log('Generated slug:', slug);
    });
</script>
@endsection
