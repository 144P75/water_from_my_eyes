<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>User</title>
</head>
<body>
@extends('layouts.stock_layout')

@section('title', 'User')
@section('content')
<!-- User Section -->
<section class="bg-white rounded-xl shadow-sm border border-slate-200 dark:border-slate-100 overflow-hidden">
<div class="p-6 border-b border-slate-200  flex justify-between items-center">
<div class="flex items-center gap-3">
<span class="material-icons text-primary">person</span>
<h2 class="text-lg font-bold">User Information</h2>
</div>
<button class="text-sm text-primary font-semibold hover:underline">+ Add New User</button>
</div>
<div class="p-6">
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="space-y-2">
<label class="text-sm font-semibold text-slate-600 dark:text-slate-400">Username</label>
<div class="relative">
<input class="w-full pl-10 pr-4 py-3 rounded-lg border-slate-200  bg-slate-50 focus:ring-2 focus:ring-primary focus:border-transparent transition-all" placeholder="Search by name or ID..." type="text" value=""/>
</div>
</div>
<div class="space-y-2">
<label class="text-sm font-semibold text-slate-600 dark:text-slate-400">Phone Number</label>
<input class="w-full px-4 py-3 rounded-lg border-slate-200  bg-slate-50 text-slate-500 cursor-not-allowed" readonly="" type="text" value="+1 (555) 012-3456"/>
</div>
<div class="md:col-span-2 space-y-2">
<label class="text-sm font-semibold text-slate-600 dark:text-slate-400">User Address</label>
<input class="w-full px-4 py-3 rounded-lg border-slate-200  bg-slate-50 text-slate-500 cursor-not-allowed" readonly="" type="text" value="452 Industrial Way, Suite B, New York, NY"/>
</div>
</div>
</div>
</section>


@endsection
</body>
</html>
