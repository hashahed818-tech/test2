<?php

use App\Models\Order;
use App\Models\Order_item;
use App\Notifications\ReturnDateReminder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function(){
$upcoming=Order_item::with(['order.user','book'])
->whereDate('return_date',now()->addDays(2))
->whereHas('order',function($q){
    $q->where('status','sent');
})
->get();

foreach($upcoming as $item){
    $item->order->user->notify(
        new ReturnDateReminder(
            $item->book->title,
            $item->return_date->format('Y-m-d')
        )
        );
    }
})->daily();//everyMinute(); للعمل عليها