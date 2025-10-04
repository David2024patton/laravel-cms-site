<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PestController extends Controller
{
    /**
     * Display the ants page.
     *
     * @return \Illuminate\View\View
     */
    public function ants()
    {
        return view('pages.pest.ants');
    }

    /**
     * Display the ant control page.
     *
     * @return \Illuminate\View\View
     */
    public function antControl()
    {
        return view('pages.pest.ant-control');
    }

    /**
     * Display the bed bugs page.
     *
     * @return \Illuminate\View\View
     */
    public function bedBugs()
    {
        return view('pages.pest.bed-bugs');
    }

    /**
     * Display the bed bug control page.
     *
     * @return \Illuminate\View\View
     */
    public function bedBugControl()
    {
        return view('pages.pest.bed-bug-control');
    }

    /**
     * Display the mosquitoes page.
     *
     * @return \Illuminate\View\View
     */
    public function mosquitoes()
    {
        return view('pages.pest.mosquitoes');
    }

    /**
     * Display the mosquito control page.
     *
     * @return \Illuminate\View\View
     */
    public function mosquitoControl()
    {
        return view('pages.pest.mosquito-control');
    }

    /**
     * Display the rodents page.
     *
     * @return \Illuminate\View\View
     */
    public function rodents()
    {
        return view('pages.pest.rodents');
    }

    /**
     * Display the rodent control page.
     *
     * @return \Illuminate\View\View
     */
    public function rodentControl()
    {
        return view('pages.pest.rodent-control');
    }

    /**
     * Display the spiders page.
     *
     * @return \Illuminate\View\View
     */
    public function spiders()
    {
        return view('pages.pest.spiders');
    }

    /**
     * Display the spider control page.
     *
     * @return \Illuminate\View\View
     */
    public function spiderControl()
    {
        return view('pages.pest.spider-control');
    }

    /**
     * Display the termites page.
     *
     * @return \Illuminate\View\View
     */
    public function termites()
    {
        return view('pages.pest.termites');
    }

    /**
     * Display the termite control page.
     *
     * @return \Illuminate\View\View
     */
    public function termiteControl()
    {
        return view('pages.pest.termite-control');
    }

    /**
     * Display the wasps page.
     *
     * @return \Illuminate\View\View
     */
    public function wasps()
    {
        return view('pages.pest.wasps');
    }

    /**
     * Display the wasp control page.
     *
     * @return \Illuminate\View\View
     */
    public function waspControl()
    {
        return view('pages.pest.wasp-control');
    }
}





