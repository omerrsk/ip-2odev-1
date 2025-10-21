@extends('layout')

@section('title')
    Başvuru Formu
@endsection

@section('css')
    <link rel="stylesheet" href="../css/basvuru.css">
@endsection

@section('style')
    body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f7fa;
    padding: 20px;
    color: #333;
    }

    .header-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    }

    .header-bar h1 {
    margin: 0;
    font-size: 28px;
    color: #2c3e50;
    }

    .theme {
    position: absolute;
    right: 20px;
    display: inline-flex;
    border: 1px solid #dcdde1;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 20px;
    }

    .theme button {
    padding: 10px 20px;
    background: transparent;
    border: none;
    font-weight: 600;
    color: #2c3e50;
    cursor: pointer;
    position: relative;
    z-index: 1;
    transition: color 0.3s;
    }

    .theme .slider {
    position: absolute;
    top: 0;
    bottom: 0;
    width: 50%;
    background-color: #dff9fb;
    z-index: 0;
    transition: transform 0.3s ease;
    }

    .theme button.active {
    color: #0984e3;
    }

    body.dark #lightBtn {
        color: #dcdde1;
    }

    @media (max-width: 768px) {
    .theme {
    right: auto;
    left: auto;
    top: 10px;
    width: 150px;
    height: 35px;
    }

    .theme button {
    width: 75px;
    font-size: 0.7rem;
    padding: 2px 5px;
    }

    .header-bar h1 {
    margin-top: 20px;
    }
    }

    body.dark {
    background-color: #2c3e50;
    color: #ecf0f1;
    }

    body.dark label {
    color: #ffffff;
    }

    body.dark h1 {
    color: #ffffff;
    }

    body.dark .form-group {
    background-color: #34495e;
    border-color: #2f3640;
    color: #ecf0f1;
    }

    body.dark input,
    body.dark textarea,
    body.dark select {
    background-color: #3b4a59;
    color: #ecf0f1;
    border-color: #c9c9c9ff;
    }

    body.dark input:focus,
    body.dark textarea:focus,
    body.dark select:focus {
    border-color: #74b9ff;
    box-shadow: 0 0 0 2px rgba(116, 185, 255, 0.2);
    }

    body.dark .theme-toggle .slider {
    background-color: #636e72;
    }

    body.dark .theme-toggle button {
    color: #dcdde1;
    }

    body.dark .theme-toggle button.active {
    color: #00cec9;
    }

    body.dark button[type="submit"] {
    background-color: #00b894;
    }

    body.dark button[type="submit"]:hover {
    background-color: #019875;
    }

    h1 {
    color: #2c3e50;
    text-align: center;
    }

    a {
    display: inline-block;
    margin: 10px auto;
    text-align: center;
    color: #3498db;
    font-weight: 500;
    }

    .form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 30px;
    }

    .form-group {
    background-color: #ffffff;
    border: 1px solid #dfe6e9;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    }

    label {
    font-weight: 600;
    margin-bottom: 8px;
    color: #2d3436;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"],
    input[type="file"],
    textarea,
    select {
    padding: 10px;
    border: 1px solid #ced6e0;
    border-radius: 5px;
    font-size: 14px;
    transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="date"]:focus,
    textarea:focus,
    select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
    outline: none;
    }

    textarea {
    resize: vertical;
    min-height: 80px;
    }

    .error {
    color: #e74c3c;
    font-size: 13px;
    margin-top: 5px;
    }

    button[type="submit"] {
    margin-top: 30px;
    grid-column: 1 / -1;
    padding: 12px 20px;
    font-size: 16px;
    background-color: #2ecc71;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
    background-color: #27ae60;
    }

    input[type="radio"],
    input[type="checkbox"] {
    margin-right: 6px;
    }

    .success-form {
    border: 1px solid rgb(0, 116, 0);
    background-color: rgba(121, 212, 121, 1);
    color: rgba(24, 155, 24, 1);
    padding: 8px;
    font-weight: bold;
    }

    .error-form {
    border: 1px solid rgba(194, 0, 0, 1);
    background-color: rgba(247, 100, 100, 1);
    color: rgba(223, 33, 33, 1);
    top: 5px;
    padding: 8px;
    font-weight: bold;
    }
@endsection

@section('content')

    <div class="header-bar">
        <h1>İş Başvuru Formu</h1>
        <div class="theme">
            <button id="lightBtn" class="active">Varsayılan</button>
            <button id="darkBtn">Karanlık Mod</button>
            <div class="slider"></div>
        </div>
    </div><a href="/">Anasayfa</a>>Başvuru

    @if ($errors->any())
        <div class="error-form">Formda eksik veya hatalı alanlar var! Lütfen kontrol ediniz.</div>

    @endif

    @if (session('success'))
        <div class="success-form">{{ session('success') }}</div>
    @endif

    <form method="post" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label>Ad</label>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="name" value="{{ old('name') }}">
            </div>

            <div class="form-group">
                <label>Soyad</label>
                @error('surname')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="surname" value="{{ old('surname') }}">
            </div>

            <div class="form-group">
                <label>E-posta</label>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="email" value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label>Telefon</label>
                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="phone" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label>T.C. Kimlik No</label>
                @error('tc')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="tc" value="{{ old('tc') }}">
            </div>

            <div class="form-group">
                <label>Cinsiyet</label>
                @error('gender')
                    <div class="error">{{ $message }}</div>
                @enderror
                <div>
                    <input type="radio" name="gender" value="Erkek" {{ old('gender') == 'Erkek' ? 'checked' : '' }}> Erkek
                    <input type="radio" name="gender" value="Kadın" {{ old('gender') == 'Kadın' ? 'checked' : '' }}> Kadın
                </div>
            </div>

            <div class="form-group">
                <label>Doğum Tarihi</label>
                @error('birthdate')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="date" name="birthdate" value="{{ old('birthdate') }}">
            </div>

            <div class="form-group">
                <label>Doğum Yeri</label>
                @error('birthplace')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="birthplace" value="{{ old('birthplace') }}">
            </div>

            <div class="form-group">
                <label>Adres</label>
                @error('address')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="address">{{ old('address') }}</textarea>
            </div>

            <div class="form-group">
                <label>Mezuniyet Durumu</label>
                @error('education')
                    <div class="error">{{ $message }}</div>
                @enderror
                <select name="education">
                    <option value="">Seçiniz</option>
                    <option value="lise" {{ old('education') == 'lise' ? 'selected' : '' }}>Lise</option>
                    <option value="önlisans" {{ old('education') == 'önlisans' ? 'selected' : '' }}>Önlisans</option>
                    <option value="lisans" {{ old('education') == 'lisans' ? 'selected' : '' }}>Lisans</option>
                    <option value="yükseklisans" {{ old('education') == 'yükseklisans' ? 'selected' : '' }}>Yüksek Lisans
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>LinkedIn Profiliniz(yoksa boş bırakın)</label>
                @error('linkedin')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="linkedin" value="{{ old('linkedin') }}">
            </div>

            <div class="form-group">
                <label>GitHub Profiliniz(yoksa boş bırakın)</label>
                @error('portfolio')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="portfolio" value="{{ old('portfolio') }}">
            </div>

            <div class="form-group">
                <label>Toplam İş Tecrübeniz (Yıl)</label>
                @error('experience_years')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="number" name="experience_years" value="{{ old('experience_years') }}">
            </div>

            <div class="form-group">
                <label>Son Çalıştığınız Şirket</label>
                @error('last_company')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="last_company" value="{{ old('last_company') }}">
            </div>

            <div class="form-group">
                <label>Son Pozisyonunuz</label>
                @error('last_position')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="last_position" value="{{ old('last_position') }}">
            </div>

            <div class="form-group">
                <label>Çalışmak İstediğiniz Pozisyon</label>
                @error('desired_position')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="desired_position" value="{{ old('desired_position') }}">
            </div>

            <div class="form-group">
                <label>Sizi Bu Pozisyona Çeken Nedir?</label>
                @error('why_this_position')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="why_this_position">{{ old('why_this_position') }}</textarea>
            </div>

            <div class="form-group">
                <label>Hangi şehirde çalışmak istersiniz?</label>
                @error('preferred_city')
                    <div class="error">{{ $message }}</div>
                @enderror
                <select name="preferred_city">
                    <option value="">Seçiniz</option>
                    @php
                        $cities = [
                            'İstanbul',
                            'Ankara',
                            'İzmir',
                            'Adana',
                            'Adıyaman',
                            'Afyonkarahisar',
                            'Ağrı',
                            'Aksaray',
                            'Amasya',
                            'Antalya',
                            'Ardahan',
                            'Artvin',
                            'Aydın',
                            'Balıkesir',
                            'Bartın',
                            'Batman',
                            'Bayburt',
                            'Bilecik',
                            'Bingöl',
                            'Bitlis',
                            'Bolu',
                            'Burdur',
                            'Bursa',
                            'Çanakkale',
                            'Çankırı',
                            'Çorum',
                            'Denizli',
                            'Diyarbakır',
                            'Düzce',
                            'Edirne',
                            'Elazığ',
                            'Erzincan',
                            'Erzurum',
                            'Eskişehir',
                            'Gaziantep',
                            'Giresun',
                            'Gümüşhane',
                            'Hakkari',
                            'Hatay',
                            'Iğdır',
                            'Isparta',
                            'Mersin',
                            'Karabük',
                            'Karaman',
                            'Kars',
                            'Kastamonu',
                            'Kayseri',
                            'Kırıkkale',
                            'Kırklareli',
                            'Kırşehir',
                            'Kilis',
                            'Kocaeli',
                            'Konya',
                            'Kütahya',
                            'Malatya',
                            'Manisa',
                            'Kahramanmaraş',
                            'Mardin',
                            'Muğla',
                            'Muş',
                            'Nevşehir',
                            'Niğde',
                            'Ordu',
                            'Osmaniye',
                            'Rize',
                            'Sakarya',
                            'Samsun',
                            'Siirt',
                            'Sinop',
                            'Sivas',
                            'Şırnak',
                            'Tekirdağ',
                            'Tokat',
                            'Trabzon',
                            'Tunceli',
                            'Şanlıurfa',
                            'Uşak',
                            'Van',
                            'Yalova',
                            'Yozgat',
                            'Zonguldak'
                        ];
                    @endphp
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" {{ old('preferred_city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Askerlik Durumu</label>
                @error('military_status')
                    <div class="error">{{ $message }}</div>
                @enderror
                <select name="military_status">
                    <option value="">Seçiniz</option>
                    <option value="Yapıldı" {{ old('military_status') == 'Yapıldı' ? 'selected' : '' }}>Yapıldı</option>
                    <option value="Tecilli" {{ old('military_status') == 'Tecilli' ? 'selected' : '' }}>Tecilli</option>
                    <option value="Muaf" {{ old('military_status') == 'Muaf' ? 'selected' : '' }}>Muaf</option>
                </select>
            </div>

            <div class="form-group">
                <label>Sürücü Belgesi</label>
                @error('driver_license')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="driver_license" value="{{ old('driver_license') }}">
            </div>

            <div class="form-group">
                <label>Beklediğiniz Maaş (₺)</label>
                @error('salary_expectation')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="salary_expectation" id="salary_expectation"
                    value="{{ old('salary_expectation') }}">
            </div>

            <div class="form-group">
                <label>Seyahat Engelin var mı?</label>
                @error('travel_availability')
                    <div class="error">{{ $message }}</div>
                @enderror
                <select name="travel_availability">
                    <option value="">Seçiniz</option>
                    <option value="Evet" {{ old('travel_availability') == 'Evet' ? 'selected' : '' }}>Evet</option>
                    <option value="Hayır" {{ old('travel_availability') == 'Hayır' ? 'selected' : '' }}>Hayır</option>
                </select>
            </div>

            <div class="form-group">
                <label>Vardiyalı çalışabilir misiniz?</label>
                @error('shift_availability')
                    <div class="error">{{ $message }}</div>
                @enderror
                <select name="shift_availability">
                    <option value="">Seçiniz</option>
                    <option value="Evet" {{ old('shift_availability') == 'Evet' ? 'selected' : '' }}>Evet</option>
                    <option value="Hayır" {{ old('shift_availability') == 'Hayır' ? 'selected' : '' }}>Hayır</option>
                </select>
            </div>

            <div class="form-group">
                <label>Kullandığınız Yazılımlar</label>
                @error('software_tools')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="software_tools" value="{{ old('software_tools') }}">
            </div>

            <div class="form-group">
                <label>Yabancı Diller</label>
                @error('languages')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="languages" value="{{ old('languages') }}">
            </div>

            <div class="form-group">
                <label>Referans Kişi Adı</label>
                @error('reference_name')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="reference_name" value="{{ old('reference_name') }}">
            </div>

            <div class="form-group">
                <label>Referans Kişi Telefonu</label>
                @error('reference_phone')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="reference_phone" value="{{ old('reference_phone') }}">
            </div>

            <div class="form-group">
                <label>Referans Kişi Pozisyonu</label>
                @error('reference_position')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="reference_position" value="{{ old('reference_position') }}">
            </div>

            <div class="form-group">
                <label>Kariyer Hedefiniz</label>
                @error('career_goal')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="career_goal">{{ old('career_goal') }}</textarea>
            </div>

            <div class="form-group">
                <label>Güçlü Yönleriniz</label>
                @error('strengths')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="strengths">{{ old('strengths') }}</textarea>
            </div>

            <div class="form-group">
                <label>Geliştirmek İstediğiniz Yönler</label>
                @error('improvements')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="improvements">{{ old('improvements') }}</textarea>
            </div>

            <div class="form-group">
                <label>5 Yıl Sonra Kendinizi Nerede Görüyorsunuz?</label>
                @error('future_vision')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="future_vision">{{ old('future_vision') }}</textarea>
            </div>

            <div class="form-group">
                <label>Takım Çalışmasına Yatkınlığınız</label>
                @error('teamwork')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="teamwork">{{ old('teamwork') }}</textarea>
            </div>

            <div class="form-group">
                <label>Stresli durumlarla başa çıkma yönteminiz nedir?</label>
                @error('stress_management')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="stress_management">{{ old('stress_management') }}</textarea>
            </div>

            <div class="form-group">
                <label>Boş zamanlarınızı nasıl değerlendirirsiniz?</label>
                @error('hobbies')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="hobbies">{{ old('hobbies') }}</textarea>
            </div>

            <div class="form-group">
                <label>Kişisel Web Sitesi</label>
                @error('website')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="website" value="{{ old('website') }}">
            </div>

            <div class="form-group">
                <label>Sertifikalarınız</label>
                @error('certificates')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="text" name="certificates" value="{{ old('certificates') }}">
            </div>

            <div class="form-group">
                <label>Kendinizi Kısaca Tanıtın</label>
                @error('about')
                    <div class="error">{{ $message }}</div>
                @enderror
                <textarea name="about">{{ old('about') }}</textarea>
            </div>

            <div class="form-group">
                <label>CV Yükle</label>
                @error('cv')
                    <div class="error">{{ $message }}</div>
                @enderror
                <input type="file" name="cv">
            </div>

            <div class="form-group">
                <label>İletişim Tercihi</label>
                @error('contact')
                    <div class="error">{{ $message }}</div>
                @enderror
                <div>
                    <input type="checkbox" name="contact[]" value="Telefon" {{ is_array(old('contact')) && in_array('Telefon', old('contact')) ? 'checked' : '' }}> Telefon
                    <input type="checkbox" name="contact[]" value="Mail" {{ is_array(old('contact')) && in_array('Mail', old('contact')) ? 'checked' : '' }}> Mail
                    <input type="checkbox" name="contact[]" value="SMS" {{ is_array(old('contact')) && in_array('SMS', old('contact')) ? 'checked' : '' }}> SMS
                </div>
            </div>
            <button type="submit">Gönder</button>
        </div>

    </form>
    <script>
        const salaryInput = document.getElementById('salary_expectation');

        salaryInput.addEventListener('input', function (e) {
            let rawValue = e.target.value.replace(/\D/g, '');
            if (rawValue) {
                const formatted = Number(rawValue).toLocaleString('tr-TR');
                e.target.value = formatted;
            }
        });

        const lightBtn = document.getElementById('lightBtn');
        const darkBtn = document.getElementById('darkBtn');
        const slider = document.querySelector('.theme .slider');

        function activateMode(mode) {
            if (mode === 'dark') {
                document.body.classList.add('dark');
                darkBtn.classList.add('active');
                lightBtn.classList.remove('active');
                slider.style.transform = 'translateX(100%)';
            } else {
                document.body.classList.remove('dark');
                lightBtn.classList.add('active');
                darkBtn.classList.remove('active');
                slider.style.transform = 'translateX(0%)';
            }
            localStorage.setItem('theme', mode);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme') || 'light';
            activateMode(savedTheme);
        });

        lightBtn.addEventListener('click', () => activateMode('light'));
        darkBtn.addEventListener('click', () => activateMode('dark'));
    </script>
@endsection