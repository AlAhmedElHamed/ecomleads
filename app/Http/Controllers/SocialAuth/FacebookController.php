<?php

namespace App\Http\Controllers\SocialAuth;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Services\Facebook\FacebookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacebookController extends Controller
{
    public function __construct(
        protected FacebookService $facebookService
    ) {}

    public function redirect()
    {
        return redirect($this->facebookService->getLoginUrl());
    }

    public function callback(Request $request)
    {
        try {
            DB::beginTransaction();

            $accountData = $this->facebookService->handleCallback($request->code);
            
            $account = SocialAccount::updateOrCreate(
                [
                    'platform' => 'facebook',
                    'platform_id' => $accountData['platform_id']
                ],
                [
                    'user_id' => auth()->id(),
                    'access_token' => $accountData['access_token'],
                    'token_expires_at' => $accountData['token_expires_at'],
                    'name' => $accountData['name'],
                    'email' => $accountData['email'],
                    'avatar' => $accountData['avatar'],
                ]
            );

            // Fetch and sync ad accounts
            $this->facebookService->setAccount($account);
            $adAccounts = $this->facebookService->getAdAccounts();
            
            foreach ($adAccounts as $adAccountData) {
                $account->adAccounts()->updateOrCreate(
                    [
                        'platform_account_id' => $adAccountData['platform_account_id']
                    ],
                    array_merge($adAccountData, ['user_id' => auth()->id()])
                );
            }

            DB::commit();

            return redirect()->route('dashboard')
                ->with('success', 'Facebook account connected successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            
            return redirect()->route('dashboard')
                ->with('error', 'Failed to connect Facebook account. Please try again.');
        }
    }
}
