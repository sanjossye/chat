<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <!-- Top Stats Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <!-- Active Groups Card -->
            <div class="relative aspect-video overflow-hidden rounded-xl border border-green-500/30 bg-black/40 backdrop-blur-sm">
                <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 to-transparent"></div>
                <div class="relative z-10 flex h-full flex-col justify-between p-6">
                    <div class="flex items-center gap-2">
                        <div class="h-2 w-2 animate-pulse rounded-full bg-green-500"></div>
                        <span class="font-mono text-xs text-green-500">ACTIVE_GROUPS</span>
                    </div>
                    <div>
                        <div class="font-mono text-4xl font-bold text-green-400">24</div>
                        <div class="font-mono text-xs text-green-500/70">groups online</div>
                    </div>
                    <div class="font-mono text-xs text-green-500/50">
                        <span class="text-green-400">↑ 12%</span> dari minggu lalu
                    </div>
                </div>
            </div>

            <!-- Total Messages Card -->
            <div class="relative aspect-video overflow-hidden rounded-xl border border-cyan-500/30 bg-black/40 backdrop-blur-sm">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 to-transparent"></div>
                <div class="relative z-10 flex h-full flex-col justify-between p-6">
                    <div class="flex items-center gap-2">
                        <div class="h-2 w-2 animate-pulse rounded-full bg-cyan-500"></div>
                        <span class="font-mono text-xs text-cyan-500">TOTAL_MESSAGES</span>
                    </div>
                    <div>
                        <div class="font-mono text-4xl font-bold text-cyan-400">1.2K</div>
                        <div class="font-mono text-xs text-cyan-500/70">pesan hari ini</div>
                    </div>
                    <div class="font-mono text-xs text-cyan-500/50">
                        <span class="text-cyan-400">↑ 234</span> dalam 1 jam terakhir
                    </div>
                </div>
            </div>

            <!-- Active Users Card -->
            <div class="relative aspect-video overflow-hidden rounded-xl border border-purple-500/30 bg-black/40 backdrop-blur-sm">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-transparent"></div>
                <div class="relative z-10 flex h-full flex-col justify-between p-6">
                    <div class="flex items-center gap-2">
                        <div class="h-2 w-2 animate-pulse rounded-full bg-purple-500"></div>
                        <span class="font-mono text-xs text-purple-500">ACTIVE_USERS</span>
                    </div>
                    <div>
                        <div class="font-mono text-4xl font-bold text-purple-400">342</div>
                        <div class="font-mono text-xs text-purple-500/70">users online</div>
                    </div>
                    <div class="font-mono text-xs text-purple-500/50">
                        <span class="text-purple-400">↑ 28</span> baru bergabung
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area - Group Chat List -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-green-500/30 bg-black/40 backdrop-blur-sm">
            <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 to-transparent"></div>
            
            <!-- Header -->
            <div class="relative z-10 border-b border-green-500/30 bg-black/60 p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm text-green-500">[root@dashboard ~]$</span>
                            <span class="font-mono text-sm text-green-400">ls -la /groups</span>
                        </div>
                    </div>
                    <div class="font-mono text-xs text-green-500/70">
                        Last updated: <span class="text-green-400">{{ date('H:i:s') }}</span>
                    </div>
                </div>
            </div>

            <!-- Group List -->
            <div class="relative z-10 h-full overflow-y-auto p-4">
                <div class="space-y-3">
                    <!-- Group Item 1 -->
                    <div class="group relative overflow-hidden rounded-lg border border-green-500/20 bg-black/60 p-4 transition-all hover:border-green-500/50 hover:bg-black/80">
                        <div class="flex items-start justify-between">
                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-green-500/30 bg-green-500/10 font-mono text-lg font-bold text-green-400">
                                    #1
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-mono font-semibold text-green-400">CyberSec Indonesia</h3>
                                        <span class="rounded-full bg-green-500/20 px-2 py-0.5 font-mono text-xs text-green-400">VIP</span>
                                    </div>
                                    <p class="font-mono text-sm text-green-500/70">Diskusi tentang keamanan siber dan ethical hacking</p>
                                    <div class="flex gap-4 font-mono text-xs text-green-500/50">
                                        <span>👥 156 members</span>
                                        <span>💬 89 pesan hari ini</span>
                                        <span>🕐 Terakhir aktif: 2 menit lalu</span>
                                    </div>
                                </div>
                            </div>
                            <div class="h-3 w-3 animate-pulse rounded-full bg-green-500"></div>
                        </div>
                    </div>

                    <!-- Group Item 2 -->
                    <div class="group relative overflow-hidden rounded-lg border border-cyan-500/20 bg-black/60 p-4 transition-all hover:border-cyan-500/50 hover:bg-black/80">
                        <div class="flex items-start justify-between">
                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-cyan-500/30 bg-cyan-500/10 font-mono text-lg font-bold text-cyan-400">
                                    #2
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-mono font-semibold text-cyan-400">Dev Ops Warriors</h3>
                                        <span class="rounded-full bg-cyan-500/20 px-2 py-0.5 font-mono text-xs text-cyan-400">PRO</span>
                                    </div>
                                    <p class="font-mono text-sm text-cyan-500/70">Komunitas DevOps, Cloud, dan Infrastructure</p>
                                    <div class="flex gap-4 font-mono text-xs text-cyan-500/50">
                                        <span>👥 234 members</span>
                                        <span>💬 145 pesan hari ini</span>
                                        <span>🕐 Terakhir aktif: 5 menit lalu</span>
                                    </div>
                                </div>
                            </div>
                            <div class="h-3 w-3 animate-pulse rounded-full bg-cyan-500"></div>
                        </div>
                    </div>

                    <!-- Group Item 3 -->
                    <div class="group relative overflow-hidden rounded-lg border border-purple-500/20 bg-black/60 p-4 transition-all hover:border-purple-500/50 hover:bg-black/80">
                        <div class="flex items-start justify-between">
                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-purple-500/30 bg-purple-500/10 font-mono text-lg font-bold text-purple-400">
                                    #3
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-mono font-semibold text-purple-400">Blockchain Enthusiast</h3>
                                    </div>
                                    <p class="font-mono text-sm text-purple-500/70">Diskusi Web3, Smart Contract, dan Cryptocurrency</p>
                                    <div class="flex gap-4 font-mono text-xs text-purple-500/50">
                                        <span>👥 98 members</span>
                                        <span>💬 67 pesan hari ini</span>
                                        <span>🕐 Terakhir aktif: 15 menit lalu</span>
                                    </div>
                                </div>
                            </div>
                            <div class="h-3 w-3 animate-pulse rounded-full bg-purple-500"></div>
                        </div>
                    </div>

                    <!-- Group Item 4 -->
                    <div class="group relative overflow-hidden rounded-lg border border-yellow-500/20 bg-black/60 p-4 transition-all hover:border-yellow-500/50 hover:bg-black/80">
                        <div class="flex items-start justify-between">
                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-yellow-500/30 bg-yellow-500/10 font-mono text-lg font-bold text-yellow-400">
                                    #4
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-mono font-semibold text-yellow-400">AI & Machine Learning</h3>
                                    </div>
                                    <p class="font-mono text-sm text-yellow-500/70">Diskusi tentang AI, ML, dan Deep Learning</p>
                                    <div class="flex gap-4 font-mono text-xs text-yellow-500/50">
                                        <span>👥 312 members</span>
                                        <span>💬 201 pesan hari ini</span>
                                        <span>🕐 Terakhir aktif: 1 menit lalu</span>
                                    </div>
                                </div>
                            </div>
                            <div class="h-3 w-3 animate-pulse rounded-full bg-yellow-500"></div>
                        </div>
                    </div>

                    <!-- Group Item 5 -->
                    <div class="group relative overflow-hidden rounded-lg border border-red-500/20 bg-black/60 p-4 transition-all hover:border-red-500/50 hover:bg-black/80">
                        <div class="flex items-start justify-between">
                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-red-500/30 bg-red-500/10 font-mono text-lg font-bold text-red-400">
                                    #5
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-mono font-semibold text-red-400">Bug Bounty Hunters</h3>
                                        <span class="rounded-full bg-red-500/20 px-2 py-0.5 font-mono text-xs text-red-400">ELITE</span>
                                    </div>
                                    <p class="font-mono text-sm text-red-500/70">Komunitas bug bounty dan vulnerability research</p>
                                    <div class="flex gap-4 font-mono text-xs text-red-500/50">
                                        <span>👥 78 members</span>
                                        <span>💬 45 pesan hari ini</span>
                                        <span>🕐 Terakhir aktif: 30 menit lalu</span>
                                    </div>
                                </div>
                            </div>
                            <div class="h-3 w-3 rounded-full bg-red-500/50"></div>
                        </div>
                    </div>

                    <!-- Group Item 6 -->
                    <div class="group relative overflow-hidden rounded-lg border border-blue-500/20 bg-black/60 p-4 transition-all hover:border-blue-500/50 hover:bg-black/80">
                        <div class="flex items-start justify-between">
                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-blue-500/30 bg-blue-500/10 font-mono text-lg font-bold text-blue-400">
                                    #6
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-mono font-semibold text-blue-400">Full Stack Developer</h3>
                                    </div>
                                    <p class="font-mono text-sm text-blue-500/70">Diskusi programming, web dev, dan software engineering</p>
                                    <div class="flex gap-4 font-mono text-xs text-blue-500/50">
                                        <span>👥 445 members</span>
                                        <span>💬 312 pesan hari ini</span>
                                        <span>🕐 Terakhir aktif: baru saja</span>
                                    </div>
                                </div>
                            </div>
                            <div class="h-3 w-3 animate-pulse rounded-full bg-blue-500"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Stats -->
            <div class="absolute bottom-0 left-0 right-0 border-t border-green-500/30 bg-black/80 p-3">
                <div class="flex items-center justify-between font-mono text-xs text-green-500/70">
                    <div class="flex gap-6">
                        <span>Total Groups: <span class="text-green-400">24</span></span>
                        <span>Active Now: <span class="text-green-400">18</span></span>
                        <span>Total Members: <span class="text-green-400">1,842</span></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-green-400">●</span>
                        <span>System Status: Online</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>