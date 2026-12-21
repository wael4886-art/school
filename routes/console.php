<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('about-school', function () { $this->comment('مدرستي المالية'); })->purpose('Show school finance app identity');
