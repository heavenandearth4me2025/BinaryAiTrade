@extends('layouts.user')
@section('title', "Binary Ai Crypto Trading - Investment options")
@section('style')
<link rel="stylesheet" href="{{url('backend/css/option.css')}}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" />
<style>
    #toast {
      transition: opacity 0.3s ease-in-out;
    }

    body {
      overflow-x: auto;
      background: #f1f5f9;
    }

    @media (max-width: 1100px) {
      .navbar{
        position: fixed;
      }

      .trade-options {
        width: 10000px;
      }
    }
  </style>
@endsection


@section('content')

   <livewire:option.trade-tracker  />

{{-- Option JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@1.1.0"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
  <script src="{{ asset('backend/js/option.js') }}"></script>
@endsection
