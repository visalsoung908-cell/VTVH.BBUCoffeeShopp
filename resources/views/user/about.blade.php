@extends('layouts.app')

@section('title', 'អំពីយើង')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4">អំពី Coffee Shop</h1>
            <p class="lead">រឿងរ៉ាវរបស់យើង កាហ្វេរបស់យើង និងចំណង់ចំណូលចិត្តរបស់យើង</p>
        </div>
    </div>
    
    <div class="row mb-5">
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600" class="img-fluid rounded shadow" alt="About Coffee Shop">
        </div>
        <div class="col-md-6">
            <h3>រឿងរ៉ាវរបស់យើង</h3>
            <p>Coffee Shop បានចាប់ផ្តើមនៅឆ្នាំ 2024 ពីគំនិតសាមញ្ញមួយ: ដើម្បីបង្កើតកាហ្វេដ៏ល្អឥតខ្ចោះដែលមនុស្សគ្រប់គ្នាអាចរីករាយបាន តាមរបៀបដែលពួកគេចូលចិត្ត។</p>
            <p>យើងជឿថាកាហ្វេគឺច្រើនជាងភេសជ្ជៈ - វាគឺជាបទពិសោធន៍មួយ។ នោះហើយជាមូលហេតុដែលយើងផ្តល់ជូននូវកម្រិតជាតិស្ករដែលអាចកំណត់បានពី 0% ទៅ 100% ដែលអនុញ្ញាតឱ្យអ្នកស្វែងរកតុល្យភាពផ្អែមដ៏ល្អឥតខ្ចោះរបស់អ្នក។</p>
            
            <h3 class="mt-4">បេសកកម្មរបស់យើង</h3>
            <p>ដើម្បីផ្តល់កាហ្វេដែលមានគុណភាពខ្ពស់បំផុត ខណៈពេលដែលផ្តល់ឱ្យអតិថិជននូវការគ្រប់គ្រងពេញលេញលើបទពិសោធន៍កាហ្វេរបស់ពួកគេ។ យើងនាំចូលគ្រាប់កាហ្វេពីកសិដ្ឋានប្រកបដោយចីរភាព ហើយអាំងវារហូតដល់ល្អឥតខ្ចោះ។</p>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12 text-center mb-4">
            <h3>ហេតុអ្វីជ្រើសរើសយើង?</h3>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5>គុណភាពធានា</h5>
                    <p>គ្រាប់កាហ្វេល្អបំផុតពីកសិដ្ឋានល្អបំផុតនៅលើពិភពលោក</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-tachometer-alt fa-3x text-primary mb-3"></i>
                    <h5>កំណត់បានតាមចិត្ត</h5>
                    <p>ជ្រើសរើសកម្រិតស្ករពី 0% ទៅ 100%</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-truck fa-3x text-info mb-3"></i>
                    <h5>ដឹកជញ្ជូនលឿន</h5>
                    <p>ដឹកជញ្ជូនលឿន និងទុកចិត្តបាន</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-smile fa-3x text-warning mb-3"></i>
                    <h5>សេវាកម្មល្អ</h5>
                    <p>បុគ្គលិកស្វាគមន៍ និងសេវាកម្មរហ័ស</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5 bg-light p-5 rounded">
        <div class="col-md-4 text-center">
            <h2 class="text-primary">500+</h2>
            <p>អតិថិជនសប្បាយចិត្ត</p>
        </div>
        <div class="col-md-4 text-center">
            <h2 class="text-primary">50+</h2>
            <p>ប្រភេទកាហ្វេ</p>
        </div>
        <div class="col-md-4 text-center">
            <h2 class="text-primary">100%</h2>
            <p>គុណភាពធានា</p>
        </div>
    </div>
</div>
@endsection