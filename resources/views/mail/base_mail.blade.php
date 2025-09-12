<div class="card" style="border: 1px solid #DDD;width: 100%;max-width: 900px;margin: 0 auto;box-shadow: 0 2px 6px #999;font-family: 'Roboto','arial';padding-bottom: 24px; border-radius: 10px">
    <div class="header" style="padding: 0;width: 100%;text-align: center; border-radius: 6px; background: #FFF">
        <img src="{{ asset('images/logo_mail.jpeg') }}" alt="">
    </div>
    <div style="padding: 0;background-color: #19177e; width: 100%;text-align: center">
        <h1 style="color: #f2eaea;font-size: 24px;font-weight: 200;margin: 0;line-height: 64px;font-family: arial;">
            @yield('assunto')
        </h1>
    </div>
    <div class="card-content" style="width: 600px;margin: 20px;padding-top: 10px;position: relative;background: #fff;z-index: 1;">
        @yield('conteudo')
    </div>
</div>
