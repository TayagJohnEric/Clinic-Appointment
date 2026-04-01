<div class="max-w-sm mx-auto bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">
    
    <!-- Image -->
    <img 
        class="w-full h-48 object-cover" 
        src="{{ $image ?? 'https://via.placeholder.com/400x200' }}" 
        alt="Card Image"
    >

    <!-- Content -->
    <div class="p-5">
        
        <!-- Title -->
        <h3 class="text-lg font-semibold text-gray-800 mb-2">
            {{ $title ?? 'Default Title' }}
        </h3>

        <!-- Description -->
        <p class="text-gray-500 text-sm mb-4">
            {{ $description ?? 'Default description here...' }}
        </p>

        <!-- Slot (extra content if needed) -->
        {{ $slot }}

        <!-- Button -->
        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-600 transition">
            {{ $button ?? 'Read More' }}
        </button>
    </div>

</div>