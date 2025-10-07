<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\AdminHelper;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {        
        $branch_id = collect(request()->segments())->last();
        if(isset($branch_id)&&$branch_id)
        {
            $data_branch = AdminHelper::branchHelper($branch_id);

            view()->share('branch', $data_branch);
        }
    }
}
