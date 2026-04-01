<div class="max-w-sm mx-auto bg-{{ $bgColor ?? 'white' }} rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">

    <!-- Cover -->
    <div class="h-24 bg-blue-500">{{ $cover ?? 'Default Cover' }}</div>

    <!-- Profile -->
    <div class="flex flex-col items-center -mt-12 px-5 pb-5">

        <!-- Avatar -->
        <img 
            class="w-24 h-24 rounded-full border-4 border-white object-cover"
            src="{{ $avatar ?? 'https://via.placeholder.com/150' }}"
            alt="User Avatar"
        >

        <!-- Name -->
        <h2 class="mt-3 text-lg font-semibold text-gray-800">
            {{ $name ?? 'John Doe' }}
        </h2>

        <!-- Role -->
        <p class="text-sm text-gray-500">
            {{ $role ?? 'Web Developer' }}
        </p>

        <!-- Bio -->
        <p class="text-center text-sm text-gray-600 mt-3">
            Passionate about building clean and user-friendly web applications.
        </p>

        <!-- Actions -->
        <div class="flex gap-3 mt-4">
            <button class="px-4 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition">
                {{ $button ?? 'Follow' }}
            </button>

            <button class="px-4 py-2 border border-gray-300 text-sm rounded-lg hover:bg-gray-100 transition">
                {{ $messageButton ?? 'Message' }}
            </button>
        </div>

    </div>
</div>