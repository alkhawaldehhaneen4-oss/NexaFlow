public function showFreeCourse()
{
    return view('lectures.free-course');
}

public function storeFreeCourse(Request $request)
{
    
    dd($request->all());
}
