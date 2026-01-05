<?php
/**
 * Example: Plugin Template with Tailwind Components
 * 
 * This example shows how to use Tailwind CSS and shadcn-style components
 * in a custom plugin template. Copy this pattern to any plugin file.
 * 
 * @package TailwindWP
 */

// Example function that could be in your plugin
function example_render_membership_form() {
    ?>
    <div class="container mx-auto px-4 py-8">
        
        <!-- Hero Section with Card -->
        <div class="max-w-2xl mx-auto mb-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Choose Your Membership</h2>
                    <p class="card-description">Select a plan that works best for you</p>
                </div>
                
                <div class="card-content">
                    <!-- Pricing Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <!-- Basic Plan -->
                        <div class="border border-slate-200 rounded-lg p-6 hover:border-slate-300 transition-colors">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-semibold">Basic</h3>
                                <span class="badge-secondary">Popular</span>
                            </div>
                            
                            <div class="mb-4">
                                <span class="text-3xl font-bold">$9</span>
                                <span class="text-slate-600">/month</span>
                            </div>
                            
                            <ul class="space-y-2 mb-6 text-sm text-slate-600">
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Access to basic content
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Monthly newsletter
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Community access
                                </li>
                            </ul>
                            
                            <button class="btn-outline w-full">Select Basic</button>
                        </div>
                        
                        <!-- Premium Plan -->
                        <div class="border-2 border-slate-900 rounded-lg p-6 relative">
                            <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                                <span class="badge-default">Best Value</span>
                            </div>
                            
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-semibold">Premium</h3>
                                <span class="badge-outline">Pro</span>
                            </div>
                            
                            <div class="mb-4">
                                <span class="text-3xl font-bold">$29</span>
                                <span class="text-slate-600">/month</span>
                            </div>
                            
                            <ul class="space-y-2 mb-6 text-sm text-slate-600">
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Everything in Basic
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Premium content library
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Priority support
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Exclusive webinars
                                </li>
                            </ul>
                            
                            <button class="btn-primary w-full">Select Premium</button>
                        </div>
                        
                    </div>
                    
                    <!-- Registration Form -->
                    <div class="border-t border-slate-200 pt-6">
                        <h3 class="text-lg font-semibold mb-4">Create Your Account</h3>
                        
                        <form class="space-y-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                                    Email Address
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="input w-full"
                                    placeholder="you@example.com"
                                    required
                                />
                            </div>
                            
                            <div>
                                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                                    Password
                                </label>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="input w-full"
                                    placeholder="••••••••"
                                    required
                                />
                            </div>
                            
                            <div class="flex items-start">
                                <input 
                                    type="checkbox" 
                                    id="terms" 
                                    name="terms" 
                                    class="rounded border-slate-300 text-slate-900 focus:ring-slate-900 mt-0.5"
                                    required
                                />
                                <label for="terms" class="ml-2 text-sm text-slate-600">
                                    I agree to the <a href="#" class="text-slate-900 hover:underline">Terms of Service</a> 
                                    and <a href="#" class="text-slate-900 hover:underline">Privacy Policy</a>
                                </label>
                            </div>
                            
                            <button type="submit" class="btn-primary w-full btn-lg">
                                Create Account & Subscribe
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="card-footer">
                    <div class="alert w-full">
                        <p class="text-sm">
                            <strong>Money-back guarantee:</strong> Cancel anytime within 30 days for a full refund.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Feature Highlights -->
        <div class="max-w-4xl mx-auto">
            <h3 class="text-2xl font-bold text-center mb-8">What You Get</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-4">
                        <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Exclusive Content</h4>
                    <p class="text-sm text-slate-600">Access hundreds of premium articles and resources</p>
                </div>
                
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-4">
                        <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Community</h4>
                    <p class="text-sm text-slate-600">Join our vibrant community of members</p>
                </div>
                
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-4">
                        <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Support</h4>
                    <p class="text-sm text-slate-600">Get help when you need it from our team</p>
                </div>
            </div>
        </div>
        
    </div>
    <?php
}

// Example: Restricted content message
function example_render_restricted_message() {
    ?>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <div class="alert alert-destructive">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold mb-1">Members Only Content</h3>
                        <p class="text-sm">You need an active membership to view this content.</p>
                        <div class="mt-4 flex gap-2">
                            <a href="#" class="btn-primary btn-sm">Subscribe Now</a>
                            <a href="#" class="btn-ghost btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// Example: User dashboard
function example_render_user_dashboard() {
    ?>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">My Dashboard</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Stats Cards -->
            <div class="card">
                <div class="card-header">
                    <p class="text-sm text-muted-foreground">Current Plan</p>
                </div>
                <div class="card-content">
                    <p class="text-2xl font-bold">Premium</p>
                    <span class="badge-default mt-2">Active</span>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <p class="text-sm text-muted-foreground">Next Billing</p>
                </div>
                <div class="card-content">
                    <p class="text-2xl font-bold">Feb 15, 2026</p>
                    <p class="text-sm text-muted-foreground mt-2">$29.00</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <p class="text-sm text-muted-foreground">Articles Read</p>
                </div>
                <div class="card-content">
                    <p class="text-2xl font-bold">47</p>
                    <p class="text-sm text-muted-foreground mt-2">This month</p>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4">
            <button class="btn-primary">Manage Subscription</button>
            <button class="btn-outline">Update Payment Method</button>
            <button class="btn-ghost">View Billing History</button>
        </div>
    </div>
    <?php
}
