<div class="flex aspect-square size-8 items-center justify-center 
    rounded-md bg-green-600 text-black 
    shadow-md shadow-green-300 border border-green-700 
    dark:bg-green-500 dark:text-black dark:shadow-green-800
    animate-pulse hover:animate-bounce
    hover:shadow-lg hover:shadow-green-400
    transition-all duration-300
    hover:scale-110 hover:rotate-12
    hover:bg-green-500 hover:border-green-500">
    
    <x-app-logo-icon class="size-5 fill-current animate-spin-slow" />
</div>

<style>
@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.animate-spin-slow {
    animation: spin-slow 3s linear infinite;
}
</style>

<div class="ms-1 grid flex-1 text-start text-sm">
    <span class="mb-0.5 truncate leading-tight font-semibold">CHAT.OS</span>
</div>
