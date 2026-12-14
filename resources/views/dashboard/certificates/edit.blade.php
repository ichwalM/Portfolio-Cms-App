@extends('layouts.dashboard')

@section('header', 'Edit Certificate')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6 flex items-center">
        <a href="{{ route('dashboard.certificates.index') }}" class="text-[#0f172a] font-bold hover:text-[#0f172a] transition-colors mr-4 flex items-center">
             <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
             Back to Certificates
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-none bg-red-500/10 border border-red-500/20 text-red-400">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dashboard.certificates.update', $certificate->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
            <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Certificate Details</h3>
            <div class="space-y-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $certificate->title) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="issuer" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Issuer</label>
                        <input type="text" name="issuer" id="issuer" value="{{ old('issuer', $certificate->issuer) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors">
                    </div>
                    <div>
                        <label for="issue_date" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Issue Year (Optional)</label>
                        <input type="number" name="issue_date" id="issue_date" value="{{ old('issue_date', $certificate->issue_date) }}" min="1900" max="2099" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="e.g. 2024">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="credential_id" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Credential ID (Optional)</label>
                        <input type="text" name="credential_id" id="credential_id" value="{{ old('credential_id', $certificate->credential_id) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors">
                    </div>
                    <div>
                        <label for="credential_url" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Credential URL (Optional)</label>
                        <input type="url" name="credential_url" id="credential_url" value="{{ old('credential_url', $certificate->credential_url) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors">
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
            <x-image-upload name="image" label="Certificate image (optional)" :current="$certificate->image" />
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard.certificates.index') }}" class="px-5 py-3 text-sm text-[#0f172a] font-bold hover:text-[#0f172a] transition-colors">Cancel</a>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-[#0f172a] font-medium py-3 px-8 rounded-none  transition-all">
                Update Certificate
            </button>
        </div>
    </form>
</div>
@endsection
