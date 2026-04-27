@extends('panel.app')

@section('title', 'Заказы')


@push('scripts')
    <script src="{{ asset('dist/js/panel/dashboard.js') }}" defer></script>
@endpush

@section('panel-content')
    <section class="dashboard">
        <div class="dashboard__columns">
            <div class="dashboard__columns-item">
                <div class="dashboard__columns-title bg-gradient-to-t from-indigo-300/5 to-indigo-500/10">Входящие</div>
                <button class="dashboard__columns-btn <?= (session()->has('status') && session('status') === '1') || old('status') === '1' ? "dashboard__columns-btn--active" : null ?>">
                    <svg class="dashboard__columns-btn--open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                        <path d="M12 8v8"/>
                    </svg>
                    <svg class="dashboard__columns-btn--close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                    </svg>
                </button>
                <form class="dashboard__columns-form form-default mb-5 <?= !( (session()->has('status') && session('status') === '1') || old('status') === '1') ? "hidden" : null ?>" method="POST" action="{{ route('panel.dashboard.add.order') }}" novalidate>
                    @csrf
                    <input name="status" type="hidden" value="1">
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('title') && old('status') === '1' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="title" type="text" value="{{ old('status') === '1' ? old('title') : null }}" placeholder="Наименование">
                        </div>
                        @if(old('status') === '1')
                            @error('title')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('summa') && old('status') === '1' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="summa" type="number" value="{{ old('status') === '1' ? old('summa') : null }}" placeholder="Сумма">
                        </div>
                        @if(old('status') === '1')
                            @error('summa')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('email') && old('status') === '1' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="email" type="text" value="{{ old('status') === '1' ? old('email') : null }}" placeholder="Email">
                        </div>
                        @if(old('status') === '1')
                            @error('email')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('client') && old('status') === '1' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="client" type="text" value="{{ old('status') === '1' ? old('client') : null }}" placeholder="Компания">
                        </div>
                        @if(old('status') === '1')
                            @error('client')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <button type="submit">Добавить</button>
                </form>
                <div class="dashboard__columns-tasks" data-status="1">
                    @if(array_key_exists(1, $orders))
                        @foreach($orders[1] as $order)
                            <div class="dashboard__columns-task" data-id="{{ $order->id }}" draggable="true">
                                <h2>{{ $order->title }}</h2>
                                <p class="dashboard__columns-taskprice">{{ $order->summa }} $</p>
                                <p class="dashboard__columns-taskcustomer">{{ $order->customer->title }}</p>
                                <time datetime="{{ $order->created_at }}">{{ \Carbon\Carbon::parse($order->created_at)->isoFormat('D MMMM Y') }}</time>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="dashboard__columns-item">
                <div class="dashboard__columns-title bg-gradient-to-t from-indigo-300/5 to-indigo-500/10">На согласовании</div>
                <button class="dashboard__columns-btn <?= (session()->has('status') && session('status') === '2') || old('status') === '2' ? "dashboard__columns-btn--active" : null ?>">
                    <svg class="dashboard__columns-btn--open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                        <path d="M12 8v8"/>
                    </svg>
                    <svg class="dashboard__columns-btn--close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                    </svg>
                </button>
                <form class="dashboard__columns-form form-default mb-5 <?= !( (session()->has('status') && session('status') === '2') || old('status') === '2') ? "hidden" : null ?>" method="POST" action="{{ route('panel.dashboard.add.order') }}" novalidate>
                    @csrf
                    <input name="status" type="hidden" value="2">
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('title') && old('status') === '2' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="title" type="text" value="{{ old('status') === '2' ? old('title') : null }}" placeholder="Наименование">
                        </div>
                        @if(old('status') === '2')
                            @error('title')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('summa') && old('status') === '2' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="summa" type="number" value="{{ old('status') === '2' ? old('summa') : null }}" placeholder="Сумма">
                        </div>
                        @if(old('status') === '2')
                            @error('summa')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('email') && old('status') === '3' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="email" type="text" value="{{ old('status') === '2' ? old('email') : null }}" placeholder="Email">
                        </div>
                        @if(old('status') === '2')
                            @error('email')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('client') && old('status') === '4' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="client" type="text" value="{{ old('status') === '2' ? old('client') : null }}" placeholder="Компания">
                        </div>
                        @if(old('status') === '2')
                            @error('client')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <button type="submit">Добавить</button>
                </form>
                <div class="dashboard__columns-tasks" data-status="2">
                    @if(array_key_exists(2, $orders))
                        @foreach($orders[2] as $order)
                            <div class="dashboard__columns-task" data-id="{{ $order->id }}" draggable="true">
                                <h2>{{ $order->title }}</h2>
                                <p class="dashboard__columns-taskprice">{{ $order->summa }} $</p>
                                <p class="dashboard__columns-taskcustomer">{{ $order->customer->title }}</p>
                                <time datetime="{{ $order->created_at }}">{{ \Carbon\Carbon::parse($order->created_at)->isoFormat('D MMMM Y') }}</time>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="dashboard__columns-item">
                <div class="dashboard__columns-title bg-gradient-to-t from-indigo-300/5 to-indigo-500/10">В производстве</div>
                <button class="dashboard__columns-btn <?= (session()->has('status') && session('status') === '3') || old('status') === '3' ? "dashboard__columns-btn--active" : null ?>">
                    <svg class="dashboard__columns-btn--open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                        <path d="M12 8v8"/>
                    </svg>
                    <svg class="dashboard__columns-btn--close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                    </svg>
                </button>
                <form class="dashboard__columns-form form-default mb-5 <?= !( (session()->has('status') && session('status') === '3') || old('status') === '3') ? "hidden" : null ?>" method="POST" action="{{ route('panel.dashboard.add.order') }}" novalidate>
                    @csrf
                    <input name="status" type="hidden" value="3">
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('title') && old('status') === '3' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="title" type="text" value="{{ old('status') === '3' ? old('title') : null }}" placeholder="Наименование">
                        </div>
                        @if(old('status') === '3')
                            @error('title')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('summa') && old('status') === '3' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="summa" type="number" value="{{ old('status') === '3' ? old('summa') : null }}" placeholder="Сумма">
                        </div>
                        @if(old('status') === '3')
                            @error('summa')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('email') && old('status') === '3' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="email" type="text" value="{{ old('status') === '3' ? old('email') : null }}" placeholder="Email">
                        </div>
                        @if(old('status') === '3')
                            @error('email')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('client') && old('status') === '3' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="client" type="text" value="{{ old('status') === '3' ? old('client') : null }}" placeholder="Компания">
                        </div>
                        @if(old('status') === '3')
                            @error('client')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <button type="submit">Добавить</button>
                </form>
                <div class="dashboard__columns-tasks" data-status="3">
                    @if(array_key_exists(3, $orders))
                        @foreach($orders[3] as $order)
                            <div class="dashboard__columns-task" data-id="{{ $order->id }}" draggable="true">
                                <h2>{{ $order->title }}</h2>
                                <p class="dashboard__columns-taskprice">{{ $order->summa }} $</p>
                                <p class="dashboard__columns-taskcustomer">{{ $order->customer->title }}</p>
                                <time datetime="{{ $order->created_at }}">{{ \Carbon\Carbon::parse($order->created_at)->isoFormat('D MMMM Y') }}</time>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="dashboard__columns-item">
                <div class="dashboard__columns-title bg-gradient-to-t from-indigo-300/5 to-indigo-500/10">Произведено</div>
                <button class="dashboard__columns-btn <?= (session()->has('status') && session('status') === '4') || old('status') === '4' ? "dashboard__columns-btn--active" : null ?>">
                    <svg class="dashboard__columns-btn--open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                        <path d="M12 8v8"/>
                    </svg>
                    <svg class="dashboard__columns-btn--close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                    </svg>
                </button>
                <form class="dashboard__columns-form form-default mb-5 <?= !( (session()->has('status') && session('status') === '4') || old('status') === '4') ? "hidden" : null ?>" method="POST" action="{{ route('panel.dashboard.add.order') }}" novalidate>
                    @csrf
                    <input name="status" type="hidden" value="4">
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('title') && old('status') === '4' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="title" type="text" value="{{ old('status') === '4' ? old('title') : null }}" placeholder="Наименование">
                        </div>
                        @if(old('status') === '4')
                            @error('title')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('summa') && old('status') === '4' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="summa" type="number" value="{{ old('status') === '4' ? old('summa') : null }}" placeholder="Сумма">
                        </div>
                        @if(old('status') === '4')
                            @error('summa')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('email') && old('status') === '4' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="email" type="text" value="{{ old('status') === '4' ? old('email') : null }}" placeholder="Email">
                        </div>
                        @if(old('status') === '4')
                            @error('email')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('client') && old('status') === '4' ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="client" type="text" value="{{ old('status') === '4' ? old('client') : null }}" placeholder="Компания">
                        </div>
                        @if(old('status') === '4')
                            @error('client')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <button type="submit">Добавить</button>
                </form>
                <div class="dashboard__columns-tasks" data-status="4">
                    @if(array_key_exists(4, $orders))
                        @foreach($orders[4] as $order)
                            <div class="dashboard__columns-task" data-id="{{ $order->id }}" draggable="true">
                                <h2>{{ $order->title }}</h2>
                                <p class="dashboard__columns-taskprice">{{ $order->summa }} $</p>
                                <p class="dashboard__columns-taskcustomer">{{ $order->customer->title }}</p>
                                <time datetime="{{ $order->created_at }}">{{ \Carbon\Carbon::parse($order->created_at)->isoFormat('D MMMM Y') }}</time>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="dashboard__columns-item">
                <div class="dashboard__columns-title bg-gradient-to-t from-indigo-300/5 to-indigo-500/10">К отгрузке</div>
                <button class="dashboard__columns-btn <?= (session()->has('status') && session('status') === '5') || old('status') === '5' ? "dashboard__columns-btn--active" : null ?>">
                    <svg class="dashboard__columns-btn--open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                        <path d="M12 8v8"/>
                    </svg>
                    <svg class="dashboard__columns-btn--close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3f3f46" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus-circle">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12h8"/>
                    </svg>
                </button>
                <form class="dashboard__columns-form form-default mb-5 <?= !( (session()->has('status') && session('status') === '5') || old('status') === '5') ? "hidden" : null ?>" method="POST" action="{{ route('panel.dashboard.add.order') }}" novalidate>
                    @csrf
                    <input name="status" type="hidden" value="5">
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('title') && old('status') === 5 ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="title" type="text" value="{{ old('status') === '5' ? old('title') : null }}" placeholder="Наименование">
                        </div>
                        @if(old('status') === '5')
                            @error('title')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('summa') && old('status') === 5 ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="summa" type="number" value="{{ old('status') === '5' ? old('summa') : null }}" placeholder="Сумма">
                        </div>
                        @if(old('status') === '5')
                            @error('summa')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('email') && old('status') === 5 ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="email" type="text" value="{{ old('status') === '5' ? old('email') : null }}" placeholder="Email">
                        </div>
                        @if(old('status') === '5')
                            @error('email')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <div class="field">
                        <div class="field__box">
                            <svg class="field__error-icon <?= $errors->has('client') && old('status') === 5 ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m15 9-6 6"/>
                                <path d="m9 9 6 6"/>
                            </svg>
                            <input name="client" type="text" value="{{ old('status') === '5' ? old('client') : null }}" placeholder="Компания">
                        </div>
                        @if(old('status') === '5')
                            @error('client')
                                <p class="field__error-text">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                    <button type="submit">Добавить</button>
                </form>
                <div class="dashboard__columns-tasks" data-status="5">
                    @if(array_key_exists(5, $orders))
                        @foreach($orders[5] as $order)
                            <div class="dashboard__columns-task" data-id="{{ $order->id }}" draggable="true">
                                <h2>{{ $order->title }}</h2>
                                <p class="dashboard__columns-taskprice">{{ $order->summa }} $</p>
                                <p class="dashboard__columns-taskcustomer">{{ $order->customer->title }}</p>
                                <time datetime="{{ $order->created_at }}">{{ \Carbon\Carbon::parse($order->created_at)->isoFormat('D MMMM Y') }}</time>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>
    @include('components.about-task')
@endsection