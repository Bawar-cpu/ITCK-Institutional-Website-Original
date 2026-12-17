@props([
    'image' => '',
    'category' => '',
    'date' => '',
    'readTime' => '',
    'title' => '',
    'description' => '',
    'author' => '',
    'authorImage' => '',
    'link' => '#'
])

<div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-transform transform hover:-translate-y-1 p-4 flex flex-col opacity-0">
    <div class="relative">
        <img src="{{ $image ?: 'https://source.unsplash.com/600x400/?laboratory,science' }}"
             alt="{{ $title }}"
             class="rounded-lg w-full h-48 sm:h-52 md:h-56 object-cover">
        <span class="absolute top-2 sm:top-3 left-2 sm:left-3 bg-blue-600 text-white text-xs px-2 py-1 sm:px-3 sm:py-1.5 rounded-full">
            {{ $category }}
        </span>
    </div>

    <div class="mt-3 sm:mt-4 flex flex-col justify-between flex-1">
        <div>
            <div class="flex items-center text-gray-500 text-xs sm:text-sm space-x-1 sm:space-x-2 mb-1">
                <span>{{ $date }}</span>
                <span>•</span>
                <span>{{ $readTime }}</span>
            </div>
            <h3 class="text-sm sm:text-lg font-semibold text-gray-800 hover:text-blue-600 transition-colors">
                {{ $title }}
            </h3>
            <p class="text-gray-600 mt-1 sm:mt-2 text-xs sm:text-sm">{{ $description }}</p>
        </div>

        <div class="mt-3 sm:mt-4 flex items-center justify-between">
            <div class="flex items-center space-x-1 sm:space-x-2">
                <img src="{{ $authorImage ?: 'https://randomuser.me/api/portraits/lego/2.jpg' }}" alt="{{ $author }}" class="w-6 h-6 sm:w-8 sm:h-8 rounded-full">
                <span class="text-xs sm:text-sm font-medium text-gray-700">{{ $author }}</span>
            </div>
            <a href="{{ $link }}" class="text-blue-600 text-xs sm:text-sm font-medium hover:underline">Read More →</a>
        </div>
    </div>
</div>

<style>
@keyframes slideUp {
  0% { opacity: 0; transform: translateY(20px); }
  100% { opacity: 1; transform: translateY(0); }
}
.animate-slide-up {
  animation: slideUp 0.5s ease forwards;
}
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const labCards = document.querySelectorAll('.opacity-0');
        labCards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('animate-slide-up');
            }, index * 150); // Staggered delay for each card
        });
    });
</script>
