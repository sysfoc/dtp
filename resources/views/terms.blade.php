@extends('layouts.master')

@section('title', 'Beyond the Spotlight:  This Is Title')
@section('description', 'Dive into the world of wealth with sydneysignature.  this is desc')
@section('og:title', 'Beyond the Spotlight:  This Is Title')
@section('og:description', 'Beyond the Spotlight:  This Is Title')
@section('og:image', '')

@section('og:url', url()->current())

@section('twitter:title', 'Beyond the Spotlight: Exploring the Financial Success of Celebrities')
@section('twitter:description', 'Dive into the world of wealth with Net Worth Mama. From celebrities to leaders, explore their riches!')
@section('twitter:image', '')
@section('content')
@push('styles')
<style>
  html {
    scroll-behavior: smooth;
  }

  .hidden {
    display: none;
  }
</style>
@endpush

<section class="mt-12 mx-4 sm:mx-16">
    <h2 class="text-center text-3xl font-bold mt-12 mb-8">Terms and Conditions</h2>
    <div class="max-w-7xl mx-auto px-4 py-4">
        <p class="text-lg mb-4"><strong>Effective Date:</strong> 12/12/2024</p>
        <p class="text-lg mb-4">Welcome to Adaptive Solutions, trading as DTP ("we," "our," or "us"). By accessing or using our website and services, you agree to comply with the following Terms and Conditions. Please read them carefully.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">1. <strong>Use of Website</strong></h3>
        <ul class="list-disc pl-6 mb-4">
            <li>You agree to use our website for lawful purposes only and in compliance with these Terms and Conditions.</li>
            <li>You must not attempt to interfere with the website’s functionality, security, or accessibility.</li>
        </ul>

        <h3 class="text-2xl font-semibold mt-8 mb-4">2. <strong>Orders and Payments</strong></h3>
        <ul class="list-disc pl-6 mb-4">
            <li>All orders are subject to acceptance and availability.</li>
            <li>Payments must be made as per the agreed terms at the time of order confirmation.</li>
            <li>We reserve the right to refuse or cancel any order at our discretion.</li>
        </ul>

        <h3 class="text-2xl font-semibold mt-8 mb-4">3. <strong>Product Information</strong></h3>
        <ul class="list-disc pl-6 mb-4">
            <li>We strive to ensure accuracy in product descriptions and pricing. However, errors may occur, and we reserve the right to correct them without prior notice.</li>
            <li>Products are subject to availability and may vary slightly from their descriptions or images.</li>
        </ul>

        <h3 class="text-2xl font-semibold mt-8 mb-4">4. <strong>Intellectual Property</strong></h3>
        <ul class="list-disc pl-6 mb-4">
            <li>All content on this website, including text, graphics, logos, and images, is the property of Adaptive Solutions or its licensors and is protected by copyright and trademark laws.</li>
            <li>You may not reproduce, distribute, or modify any content without our express permission.</li>
        </ul>

        <h3 class="text-2xl font-semibold mt-8 mb-4">5. <strong>Limitation of Liability</strong></h3>
        <p class="text-lg mb-4">We are not liable for any indirect, incidental, or consequential damages arising from your use of our website or products. Our liability is limited to the maximum extent allowed by law.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">6. <strong>Governing Law</strong></h3>
        <p class="text-lg mb-4">These Terms and Conditions are governed by and construed in accordance with the laws of [Country]. Any disputes arising under or in connection with these terms shall be subject to the exclusive jurisdiction of the courts located in [Country].</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">7. <strong>Changes to Terms</strong></h3>
        <p class="text-lg mb-4">We reserve the right to update or modify these Terms and Conditions at any time. Any changes will be posted on this page and become effective immediately.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">8. <strong>Contact Us</strong></h3>
        <p class="text-lg mb-4">If you have any questions about our Terms and Conditions, please contact us at:</p>
        <p class="text-lg mb-4"><strong>Adaptive Solutions trading as DTP</strong><br />
        Email: contact (at) dtp.com.pk</p>
    </div>
  </section>




@endsection
 @push('scripts')

@endpush