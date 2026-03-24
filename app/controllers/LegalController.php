<?php

class LegalController extends Controller
{
    public function privacy()
    {
        $this->loadView('legal/privacy', [
            'title' => 'Privacy Policy'
        ]);
    }

    public function terms()
    {
        $this->loadView('legal/terms', [
            'title' => 'Terms and Conditions'
        ]);
    }

    public function accessibility()
    {
        $this->loadView('legal/accessibility', [
            'title' => 'Accessibility Statement'
        ]);
    }
}
