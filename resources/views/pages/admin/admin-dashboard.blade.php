<x-layouts.dashboard title="Dashboard - HireWire">
    <div class="space-y-8">
        {{-- Header --}}
        <div class="opacity-0 animate-fade-in-up" style="animation-delay: 0.1s">
            <h1 class="text-3xl font-bold text-foreground">Dashboard</h1>
            <p class="text-muted-foreground mt-1">Welcome back! Here's your recruitment overview.</p>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-admin.stat-card title="Total Jobs" :value="$total_jobs" description="Active job positions" icon="briefcase"
                delay="0.15s" />
            <x-admin.stat-card title="Total Candidates" value="248" description="Registered candidates"
                icon="users" delay="0.3s" />
            <x-admin.stat-card title="Tests Conducted" value="186" description="Completed assessments"
                icon="clipboard" delay="0.45s" />
            <x-admin.stat-card title="Avg. Score" value="72%" description="Average test score" icon="trending"
                delay="0.6s" />
        </div>

        {{-- Recent Activity --}}
        <div class="rounded-lg border bg-card text-card-foreground shadow-card border-border opacity-0 animate-fade-in-up"
            style="animation-delay: 0.5s">
            <div class="flex flex-col space-y-1.5 p-6">
                <h3 class="text-xl font-semibold text-foreground">Recent Activity</h3>
            </div>
            <div class="p-6 pt-0">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-border">
                                <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Candidate</th>
                                <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Job Position
                                </th>
                                <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Score</th>
                                <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                class="border-b border-border last:border-0 table-row-hover transition-colors duration-200 cursor-pointer">
                                <td class="py-4 px-4 text-sm font-medium text-foreground">John Smith</td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">Frontend Developer</td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent text-primary transition-all duration-200 hover:bg-primary hover:text-white">
                                        85%
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">2 hours ago</td>
                            </tr>
                            <tr
                                class="border-b border-border last:border-0 table-row-hover transition-colors duration-200 cursor-pointer">
                                <td class="py-4 px-4 text-sm font-medium text-foreground">Emily Johnson</td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">Backend Developer</td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent text-primary transition-all duration-200 hover:bg-primary hover:text-white">
                                        78%
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">4 hours ago</td>
                            </tr>
                            <tr
                                class="border-b border-border last:border-0 table-row-hover transition-colors duration-200 cursor-pointer">
                                <td class="py-4 px-4 text-sm font-medium text-foreground">Michael Brown</td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">UI/UX Designer</td>
                                <td class="py-4 px-4">
                                    <!-- FIXED -->
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent text-primary transition-all duration-200 hover:bg-primary hover:text-white">
                                        92%
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">6 hours ago</td>
                            </tr>
                            <tr
                                class="border-b border-border last:border-0 table-row-hover transition-colors duration-200 cursor-pointer">
                                <td class="py-4 px-4 text-sm font-medium text-foreground">Sarah Davis</td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">Data Analyst</td>
                                <td class="py-4 px-4">
                                    <!-- FIXED -->
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent text-primary transition-all duration-200 hover:bg-primary hover:text-white">
                                        68%
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">1 day ago</td>
                            </tr>
                            <tr
                                class="border-b border-border last:border-0 table-row-hover transition-colors duration-200 cursor-pointer">
                                <td class="py-4 px-4 text-sm font-medium text-foreground">David Wilson</td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">Frontend Developer</td>
                                <td class="py-4 px-4">
                                    <!-- FIXED -->
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent text-primary transition-all duration-200 hover:bg-primary hover:text-white">
                                        74%
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-muted-foreground">1 day ago</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
