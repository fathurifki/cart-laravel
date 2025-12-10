@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    <div style="position:relative;">
        <div class="profile-container"
            style="background: #fafcff; border-radius: 10px; box-shadow: 0 2px 8px #0001; max-width: 400px; padding: 2rem; margin: 2rem auto;">
            <h2 style="margin-top:0; margin-bottom: 1rem;">User Profile</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="font-weight:bold; padding: 6px;">Name:</td>
                    <td style="padding: 6px;">
                        {{ $profile['name']['firstname'] ?? '' }} {{ $profile['name']['lastname'] ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding: 6px;">Username:</td>
                    <td style="padding: 6px;">
                        {{ $profile['username'] ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding: 6px;">Email:</td>
                    <td style="padding: 6px;">
                        {{ $profile['email'] ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding: 6px;">Phone:</td>
                    <td style="padding: 6px;">
                        {{ $profile['phone'] ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding: 6px;">Address:</td>
                    <td style="padding: 6px;">
                        {{ $profile['address']['number'] ?? '' }} {{ $profile['address']['street'] ?? '' }},
                        {{ $profile['address']['city'] ?? '' }}, {{ $profile['address']['zipcode'] ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding: 6px;">Geo:</td>
                    <td style="padding: 6px;">
                        Lat: {{ $profile['address']['geolocation']['lat'] ?? '' }},
                        Long: {{ $profile['address']['geolocation']['long'] ?? '' }}
                    </td>
                </tr>
            </table>
        </div>
    </div>
@endsection
