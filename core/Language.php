<?php

class Language {
    private static array $translations = [];
    private static array $fallbackTranslations = [];
    private static string $currentLang = 'vi';

    private static array $supportedLangs = [
        'vi' => [
            'name' => 'Tiếng Việt',
            'native' => 'Tiếng Việt',
            'flag' => '🇻🇳',
            'locale' => 'vi_VN'
        ],
        'en' => [
            'name' => 'English',
            'native' => 'English',
            'flag' => '🇬🇧',
            'locale' => 'en_US'
        ],
        'zh' => [
            'name' => 'Chinese',
            'native' => '中文',
            'flag' => '🇨🇳',
            'locale' => 'zh_CN'
        ],
        'ja' => [
            'name' => 'Japanese',
            'native' => '日本語',
            'flag' => '🇯🇵',
            'locale' => 'ja_JP'
        ],
        'hi' => [
            'name' => 'Hindi (India)',
            'native' => 'हिन्दी',
            'flag' => '🇮🇳',
            'locale' => 'hi_IN'
        ]
    ];

    public static function init(?string $forcedLang = null): void {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            @session_start();
        }

        if ($forcedLang && array_key_exists($forcedLang, self::$supportedLangs)) {
            $_SESSION['app_lang'] = $forcedLang;
        }

        if (!empty($_GET['lang']) && array_key_exists($_GET['lang'], self::$supportedLangs)) {
            $selected = strtolower(trim($_GET['lang']));
            $_SESSION['app_lang'] = $selected;
            if (!headers_sent()) {
                setcookie('app_lang', $selected, time() + (86400 * 30), '/');
            }
        }

        if (!empty($_SESSION['app_lang']) && array_key_exists($_SESSION['app_lang'], self::$supportedLangs)) {
            self::$currentLang = $_SESSION['app_lang'];
        } elseif (!empty($_COOKIE['app_lang']) && array_key_exists($_COOKIE['app_lang'], self::$supportedLangs)) {
            self::$currentLang = $_COOKIE['app_lang'];
            $_SESSION['app_lang'] = self::$currentLang;
        } else {
            self::$currentLang = 'vi';
        }

        $fallbackFile = __DIR__ . '/../languages/vi.php';
        if (file_exists($fallbackFile)) {
            self::$fallbackTranslations = require $fallbackFile;
        }

        if (self::$currentLang === 'vi') {
            self::$translations = self::$fallbackTranslations;
        } else {
            $langFile = __DIR__ . '/../languages/' . self::$currentLang . '.php';
            if (file_exists($langFile)) {
                self::$translations = require $langFile;
            } else {
                self::$translations = self::$fallbackTranslations;
            }
        }
    }

    public static function setLang(string $lang): void {
        self::init($lang);
    }

    public static function get(string $key, array $replace = []): string {
        $text = self::$translations[$key] ?? self::$fallbackTranslations[$key] ?? $key;

        if (!empty($replace)) {
            foreach ($replace as $placeholder => $value) {
                $text = str_replace(':' . $placeholder, (string)$value, $text);
            }
        }

        return $text;
    }

    public static function getCurrentLang(): string {
        return self::$currentLang;
    }

    public static function getSupportedLangs(): array {
        return self::$supportedLangs;
    }

    public static function getCurrentLangInfo(): array {
        return self::$supportedLangs[self::$currentLang] ?? self::$supportedLangs['vi'];
    }

    public static function getSwitchUrl(string $targetLang): string {
        $params = $_GET;
        $params['lang'] = $targetLang;
        return 'index.php?' . http_build_query($params);
    }

    private static array $genresMap = [
        'Hành động' => ['en' => 'Action', 'zh' => '动作', 'ja' => 'アクション', 'hi' => 'एक्शन'],
        'Tâm lý' => ['en' => 'Drama', 'zh' => '剧情', 'ja' => 'ドラマ', 'hi' => 'ड्रामा'],
        'Hài hước' => ['en' => 'Comedy', 'zh' => '喜剧', 'ja' => 'コメディ', 'hi' => 'कॉमेडी'],
        'Khoa học viễn tưởng' => ['en' => 'Sci-Fi', 'zh' => '科幻', 'ja' => 'SF', 'hi' => 'साइंस फिक्शन'],
        'Hoạt hình' => ['en' => 'Animation', 'zh' => '动画', 'ja' => 'アニメーション', 'hi' => 'एनिमेशन'],
        'Trinh thám' => ['en' => 'Mystery', 'zh' => '悬疑', 'ja' => 'ミステリー', 'hi' => 'रहस्य'],
        'Kinh dị' => ['en' => 'Horror', 'zh' => '恐怖', 'ja' => 'ホラー', 'hi' => 'हॉरर'],
        'Phiêu lưu' => ['en' => 'Adventure', 'zh' => '冒险', 'ja' => 'アドベンチャー', 'hi' => 'एडवेंचर'],
        'Gia đình' => ['en' => 'Family', 'zh' => '家庭', 'ja' => 'ファミリー', 'hi' => 'पारिवारिक'],
        'Tình cảm' => ['en' => 'Romance', 'zh' => '爱情', 'ja' => '恋愛', 'hi' => 'रोमांस']
    ];

    private static array $citiesMap = [
        'Hà Nội' => ['en' => 'Hanoi', 'zh' => '河内', 'ja' => 'ハノイ', 'hi' => 'हनोई'],
        'TP. Hồ Chí Minh' => ['en' => 'Ho Chi Minh City', 'zh' => '胡志明市', 'ja' => 'ホーチミン市', 'hi' => 'हो ची मिन्ह सिटी'],
        'Đà Nẵng' => ['en' => 'Da Nang', 'zh' => '岘港', 'ja' => 'ダナン', 'hi' => 'दा नांग'],
        'An Giang' => ['en' => 'An Giang', 'zh' => '安江', 'ja' => 'アンザン', 'hi' => 'आन गियांग']
    ];

    private static array $movieLanguagesMap = [
        'Tiếng Việt' => ['en' => 'Vietnamese', 'zh' => '越南语', 'ja' => 'ベトナム語', 'hi' => 'वियतनामी'],
        'Tiếng Anh' => ['en' => 'English', 'zh' => '英语', 'ja' => '英語', 'hi' => 'अंग्रेज़ी'],
        'Tiếng Nhật' => ['en' => 'Japanese', 'zh' => '日语', 'ja' => '日本語', 'hi' => 'जापानी'],
        'Tiếng Hàn' => ['en' => 'Korean', 'zh' => '韩语', 'ja' => '韓国語', 'hi' => 'कोरियाई'],
        'Tiếng Anh (Phụ đề Tiếng Việt)' => [
            'en' => 'English (Vietnamese Sub)',
            'zh' => '英语（越南语字幕）',
            'ja' => '英語（ベトナム語字幕）',
            'hi' => 'अंग्रेज़ी (वियतनामी सब)'
        ],
        'Tiếng Anh (Lồng tiếng & Phụ đề)' => [
            'en' => 'English (Dub & Sub)',
            'zh' => '英语（配音与字幕）',
            'ja' => '英語（吹替＆字幕）',
            'hi' => 'अंग्रेज़ी (डब और सब)'
        ],
        'Tiếng Nhật (Phụ đề Tiếng Việt)' => [
            'en' => 'Japanese (Vietnamese Sub)',
            'zh' => '日语（越南语字幕）',
            'ja' => '日本語（ベトナム語字幕）',
            'hi' => 'जापानी (वियतनामी सब)'
        ],
        'Tiếng Hàn (Phụ đề Tiếng Việt)' => [
            'en' => 'Korean (Vietnamese Sub)',
            'zh' => '韩语（越南语字幕）',
            'ja' => '韓国語（ベトナム語字幕）',
            'hi' => 'कोरियाई (वियतनामी सब)'
        ]
    ];

    private static array $moviesMap = [
        1 => [
            'en' => ['title' => 'Mai', 'synopsis' => 'The turbulent story of love and life of Mai, a therapeutic masseuse, and Duong, a wealthy romantic.'],
            'zh' => ['title' => '红梅 (Mai)', 'synopsis' => '讲述理疗按摩师阿梅与富家浪子阿阳之间充满波折的生活与爱情故事。'],
            'ja' => ['title' => 'マイ (Mai)', 'synopsis' => 'マッサージ師の女性マイと、裕福な青年ズオンの切なく波乱に満ちた愛の物語。'],
            'hi' => ['title' => 'माई (Mai)', 'synopsis' => 'माई, एक थेरेप्यूटिक मालिश करने वाली महिला, और दुओंग, एक अमीर रोमांटिक युवक के जीवन और प्यार की कहानी।']
        ],
        2 => [
            'en' => ['title' => 'Dune: Part Two', 'synopsis' => 'Paul Atreides unites with Chani and the Fremen while seeking revenge against the conspirators who destroyed his family.'],
            'zh' => ['title' => '沙丘2 (Dune: Part Two)', 'synopsis' => '保罗·厄崔迪与契妮及弗雷曼人联手，向毁灭他家族的阴谋家展开复仇，面对决定宇宙命运的抉择。'],
            'ja' => ['title' => 'デューン 砂の惑星PART2', 'synopsis' => 'ポール・アトレイデスはチャニとフレメンと共に、一族を滅ぼした者たちへの復讐の旅へ出る。'],
            'hi' => ['title' => 'डून: भाग दो (Dune: Part Two)', 'synopsis' => 'पॉल एट्रेइड्स चानी और फ्रीमैन के साथ मिलकर अपने परिवार को नष्ट करने वाले साजिशकर्ताओं से बदला लेने निकलता है।']
        ],
        3 => [
            'en' => ['title' => 'Kung Fu Panda 4', 'synopsis' => 'Po must train a new Dragon Warrior before becoming the Spiritual Leader of the Valley of Peace.'],
            'zh' => ['title' => '功夫熊猫4', 'synopsis' => '阿宝必须在晋升为和平谷精神领袖之前，寻找并训练一位全新的神龙大侠。'],
            'ja' => ['title' => 'カンフー・パンダ4', 'synopsis' => 'ポーは平和の谷の精神的指導者になる前に、新たな「龍の戦士」を見つけて修行させなければならない。'],
            'hi' => ['title' => 'कुंग फू पांडा 4 (Kung Fu Panda 4)', 'synopsis' => 'पो को शांति की घाटी का आध्यात्मिक नेता बनने से पहले एक नए ड्रैगन योद्धा को खोजना और प्रशिक्षित करना होगा।']
        ],
        4 => [
            'en' => ['title' => 'Godzilla x Kong: The New Empire', 'synopsis' => 'Godzilla and Kong must set aside their rivalry to fight a colossal undiscovered threat hidden within Hollow Earth.'],
            'zh' => ['title' => '哥斯拉大战金刚2：帝国崛起', 'synopsis' => '哥斯拉与金刚必须搁置世代世仇，携手对抗潜伏在地心空洞深处的未知巨兽威胁。'],
            'ja' => ['title' => 'ゴジラxコング 新たなる帝国', 'synopsis' => 'ゴジラとコングは確執を越え、地球空洞の奥深くに眠る未知の巨大な脅威に立ち向かう。'],
            'hi' => ['title' => 'गॉडज़िला x कॉन्ग: द न्यू एम्पायर', 'synopsis' => 'गॉडज़िला और कॉन्ग को खोखली पृथ्वी के भीतर छिपे एक विशाल अज्ञात खतरे से लड़ने के लिए एकजुट होना होगा।']
        ],
        5 => [
            'en' => ['title' => 'Face Off 7: One Wish', 'synopsis' => 'A touching story about a 73-year-old mother who raised 5 children alone. When misfortune strikes, who will care for mother?'],
            'zh' => ['title' => '变脸7：一个愿望 (Face Off 7)', 'synopsis' => '感人至深的故事，围绕一位73岁独自抚养5个子女成人的母亲展开。当母亲不幸遇险，由谁来照顾母亲成为了考验。'],
            'ja' => ['title' => 'フェイスオフ7: 一つの願い', 'synopsis' => '女手一つで5人の子どもを育て上げた73歳の母親の心温まる物語。母に事故が起きたとき、誰が世話をするのか？'],
            'hi' => ['title' => 'फेस ऑफ 7: एक इच्छा (Face Off 7)', 'synopsis' => 'एक 73 वर्षीय माँ की दिल छू लेने वाली कहानी जिसने अकेले 5 बच्चों का पालन-पोषण किया। माँ के बीमार होने पर कौन देखभाल करेगा?']
        ],
        6 => [
            'en' => ['title' => 'Deadpool & Wolverine', 'synopsis' => 'Wade Wilson returns in his iconic red suit alongside a reluctant Wolverine on a journey packed with laughs and bloody action.'],
            'zh' => ['title' => '死侍与金刚狼 (Deadpool & Wolverine)', 'synopsis' => '韦德·威尔逊穿上熟悉的红色战衣，与不情愿的金刚狼携手展开一场充满笑料与血腥动作的疯狂冒险。'],
            'ja' => ['title' => 'デッドプール＆ウルヴァリン', 'synopsis' => 'おなじみの赤いスーツを着たウェイド・ウィルソンが、気乗りしないウルヴァリンと共に、笑いと過激アクション満載の旅へ！'],
            'hi' => ['title' => 'डेडपूल और वूल्वरिन (Deadpool & Wolverine)', 'synopsis' => 'वेड विल्सन अपने परिचित लाल सूट में एक अनिच्छुक वूल्वरिन के साथ हंसी और खूनी एक्शन से भरी यात्रा पर लौटता है।']
        ],
        7 => [
            'en' => ['title' => 'Exhuma', 'synopsis' => 'Two shamans, a geomancer, and a mortician team up to exhume an ominous grave, unleashing ancient sinister forces.'],
            'zh' => ['title' => '破墓 (Exhuma)', 'synopsis' => '两位巫覡、一位风水师和一位入殓师携手在偏僻村庄迁葬一座凶险古墓，却意外释放了古老的邪恶力量。'],
            'ja' => ['title' => '破墓／エクスヒュマ (Exhuma)', 'synopsis' => '二人の巫堂、風水師、葬儀師が人里離れた不吉な墓を掘り起こし、解き放たれてしまった邪悪な力に立ち向かう。'],
            'hi' => ['title' => 'एक्सहुमा (Exhuma)', 'synopsis' => 'दो ओझा, एक फेंग शुई विशेषज्ञ और एक ताबूत निर्माता एक सुदूर कब्र को खोदते हैं, जिससे प्राचीन बुरी ताकतें जाग उठती हैं।']
        ],
        8 => [
            'en' => ['title' => 'Despicable Me 4', 'synopsis' => 'Gru and Lucy welcome Gru Jr., but a dangerous new enemy forces the entire Minions family into action.'],
            'zh' => ['title' => '神偷奶爸4', 'synopsis' => '格鲁和露西迎来了小家庭的新成员小格鲁，但一位新的致命仇敌出现，迫使小黄人全家总动员。'],
            'ja' => ['title' => '怪盗グルーのミニオン超変身', 'synopsis' => 'グルー家に新たな命グルーJr.が誕生するが、脱獄した因縁の宿敵が復讐に現れ、一家とミニオンズは大ピンチに！'],
            'hi' => ['title' => 'डेस्पिकेबल मी 4 (Despicable Me 4)', 'synopsis' => 'ग्रू और लूसी अपने नए बच्चे का स्वागत करते हैं, लेकिन एक नया दुश्मन मिनियंस परिवार को एक्शन में आने के लिए मजबूर करता है।']
        ],
        9 => [
            'en' => ['title' => 'Detective Conan: The Million-dollar Pentagram', 'synopsis' => 'Conan and Heiji Hattori face off against Kaito Kid in a mystery involving a legendary sword in Hakodate worth $1 million.'],
            'zh' => ['title' => '名侦探柯南：百万美元的五棱星', 'synopsis' => '柯南与服部平次在函馆联手，与怪盗基德围绕一把价值百万美元的名刀展开惊险博弈。'],
            'ja' => ['title' => '名探偵コナン 100万ドルの五稜星', 'synopsis' => '函館を舞台に、コナンと服部平次が怪盗キッドと激突！新選組副長・土方歳三にまつわる日本刀を巡るミステリー。'],
            'hi' => ['title' => 'डिटेक्टिव कॉनन: द मिलियन डॉलर पेंटाग्राम', 'synopsis' => 'कॉनन और हेइजी हाटोरी हाकोदाते में 1 मिलियन डॉलर मूल्य की तलवार को लेकर फैंटम चोर काइतो किड का सामना करते हैं।']
        ],
        10 => [
            'en' => ['title' => 'Joker: Folie à Deux', 'synopsis' => 'Arthur Fleck, institutionalized at Arkham awaiting trial, meets the love of his life Harley Quinn in a mad musical journey.'],
            'zh' => ['title' => '小丑2：双重狂喜', 'synopsis' => '亚瑟·弗莱克在阿卡姆精神病院等待审判，遇到了他一生的挚爱哈莉·奎茵，开启了一场疯狂的爱与音乐之舞。'],
            'ja' => ['title' => 'ジョーカー：フォリ・ア・ドゥ', 'synopsis' => 'アーカム精神病院に収監されたアーサー・フレックは、運命の女性ハーレイ・クインと出会い、狂気のミュージカルを奏で始める。'],
            'hi' => ['title' => 'जोकर: फ़ॉली अ द्यो (Joker: Folie à Deux)', 'synopsis' => 'आर्थर फ्लेक, जो अरखम शरण में मुकदमा चलने का इंतजार कर रहा है, अपने जीवन के प्यार हार्ले क्विन से मिलता है।']
        ],
        11 => [
            'en' => ['title' => 'Moana 2', 'synopsis' => 'After receiving an unexpected call from her ancestors, Moana journeys to the far seas of Oceania with Maui into dangerous waters.'],
            'zh' => ['title' => '海洋奇缘2', 'synopsis' => '在收到祖先意想不到的召唤后，莫阿娜与毛伊一同启程，前往大洋洲偏远而危险的未知海域展开冒险。'],
            'ja' => ['title' => 'モアナと伝説の海2', 'synopsis' => '先祖からの予期せぬ導きを受けたモアナは、マウイと共に再び大海原へと漕ぎ出し、危険に満ちた未知の海域へと挑む。'],
            'hi' => ['title' => 'मोआना 2 (Moana 2)', 'synopsis' => 'अपने पूर्वजों से एक पुकार प्राप्त करने के बाद, मोआना माउई के साथ ओशिनिया के सुदूर और खतरनाक पानी की यात्रा पर निकलती है।']
        ],
        12 => [
            'en' => ['title' => 'Gladiator II', 'synopsis' => 'Years after Maximus sacrifice, Lucius enters the Colosseum after his home is conquered by tyrannical emperors.'],
            'zh' => ['title' => '角斗士2 (Gladiator II)', 'synopsis' => '在英雄麦西穆斯牺牲多年后，卢修斯在故乡沦陷后被迫走入罗马斗兽场，为自由与荣耀而战。'],
            'ja' => ['title' => 'グラディエーターII 英雄を呼ぶ声', 'synopsis' => '英雄マキシマスの死から数十年、暴君たちに侵略された故郷のため、ルキウスは再びコロシアムの砂塵に立つ。'],
            'hi' => ['title' => 'ग्लैडीएटर 2 (Gladiator 2)', 'synopsis' => 'मैक्सिमस के बलिदान के कई वर्षों बाद, लूसियस अपने देश को बचाने के लिए कोलोसियम के अखाड़े में कदम रखता है।']
        ]
    ];

    private static array $promotionsMap = [
        'VIP20K' => [
            'en' => [
                'title' => 'Instant 20,000 VND Discount',
                'description' => 'Applicable for members booking during festive seasons'
            ],
            'zh' => [
                'title' => '立减 20,000 越南盾',
                'description' => '适用于节日期间订票的会员'
            ],
            'ja' => [
                'title' => '20,000 VND 即時割引',
                'description' => 'フェスティバル期間中に予約された会員様限定'
            ],
            'hi' => [
                'title' => 'तुरंत 20,000 VND की छूट',
                'description' => 'त्योहारी सीज़न में टिकट बुक करने वाले सदस्यों के लिए मान्य'
            ]
        ],
        'CINEBOOK10' => [
            'en' => [
                'title' => '10% Off for New Customers',
                'description' => 'Applicable for all orders from 100,000 VND'
            ],
            'zh' => [
                'title' => '新客专享 9 折优惠',
                'description' => '适用于满 100,000 越南盾的所有订单'
            ],
            'ja' => [
                'title' => '新規会員 10% OFF',
                'description' => '100,000 VND 以上のすべての予約に適用可能'
            ],
            'hi' => [
                'title' => 'नए ग्राहकों के लिए 10% छूट',
                'description' => '100,000 VND से अधिक के सभी ऑर्डर पर लागू'
            ]
        ]
    ];

    public static function translateGenre(?string $name): string {
        if (empty($name)) return '';
        $lang = self::$currentLang;
        if ($lang === 'vi') return $name;
        if (isset(self::$genresMap[$name][$lang])) {
            return self::$genresMap[$name][$lang];
        }
        $lower = mb_strtolower(trim($name));
        foreach (self::$genresMap as $k => $v) {
            if (mb_strtolower($k) === $lower && isset($v[$lang])) {
                return $v[$lang];
            }
        }
        return $name;
    }

    public static function translateCity(?string $name): string {
        if (empty($name)) return '';
        $lang = self::$currentLang;
        if ($lang === 'vi') return $name;
        if (isset(self::$citiesMap[$name][$lang])) {
            return self::$citiesMap[$name][$lang];
        }
        $lower = mb_strtolower(trim($name));
        $lower = str_replace(['tp. ', 'tp.'], '', $lower);
        foreach (self::$citiesMap as $k => $v) {
            $kClean = str_replace(['tp. ', 'tp.'], '', mb_strtolower($k));
            if ($kClean === $lower && isset($v[$lang])) {
                return $v[$lang];
            }
        }
        return $name;
    }

    public static function translateMovieLanguage(?string $langText): string {
        if (empty($langText)) return '';
        $lang = self::$currentLang;
        if ($lang === 'vi') return $langText;
        return self::$movieLanguagesMap[$langText][$lang] ?? $langText;
    }

    private static function findMovieIdByTitle(string $title): int {
        $t = mb_strtolower(trim($title));
        if (str_contains($t, 'lật mặt') || str_contains($t, 'một điều ước') || str_contains($t, 'face off')) return 5;
        if (str_contains($t, 'deadpool') || str_contains($t, 'wolverine')) return 6;
        if ($t === 'mai' || str_contains($t, 'mai ') || str_contains($t, ' mai')) return 1;
        if (str_contains($t, 'dune')) return 2;
        if (str_contains($t, 'kung fu panda')) return 3;
        if (str_contains($t, 'godzilla') || str_contains($t, 'đế chế mới')) return 4;
        if (str_contains($t, 'exhuma') || str_contains($t, 'quật mộ')) return 7;
        if (str_contains($t, 'kẻ trộm mặt trăng') || str_contains($t, 'despicable me')) return 8;
        if (str_contains($t, 'conan') || str_contains($t, 'thám tử lừng danh')) return 9;
        if (str_contains($t, 'joker') || str_contains($t, 'điên có đôi')) return 10;
        if (str_contains($t, 'moana')) return 11;
        if (str_contains($t, 'gladiator') || str_contains($t, 'võ sĩ giác đấu')) return 12;
        return 0;
    }

    public static function translateMovieData(array $movie): array {
        $lang = self::$currentLang;
        if ($lang === 'vi') return $movie;

        $id = (int)($movie['id'] ?? 0);
        if ($id <= 0 || !isset(self::$moviesMap[$id][$lang])) {
            $guessedId = self::findMovieIdByTitle($movie['title'] ?? '');
            if ($guessedId > 0) $id = $guessedId;
        }

        if (isset(self::$moviesMap[$id][$lang])) {
            $trans = self::$moviesMap[$id][$lang];
            if (!empty($trans['title'])) $movie['title'] = $trans['title'];
            if (!empty($trans['synopsis'])) $movie['synopsis'] = $trans['synopsis'];
        }

        if (!empty($movie['language'])) {
            $movie['language'] = self::translateMovieLanguage($movie['language']);
        }

        if (!empty($movie['genres']) && is_array($movie['genres'])) {
            foreach ($movie['genres'] as &$g) {
                if (is_array($g) && isset($g['name'])) {
                    $g['name'] = self::translateGenre($g['name']);
                }
            }
        }

        return $movie;
    }

    public static function translateLanguage(?string $langText): string {
        return self::translateMovieLanguage($langText);
    }

    public static function translateMovieTitle($param1, ?string $param2 = null): string {
        $lang = self::$currentLang;
        if (is_numeric($param1) && $param2 !== null) {
            $movieId = (int)$param1;
            $defaultTitle = $param2;
        } else {
            $defaultTitle = (string)$param1;
            $movieId = is_numeric($param2) ? (int)$param2 : self::findMovieIdByTitle($defaultTitle);
        }
        if ($lang === 'vi') return $defaultTitle;
        if ($movieId > 0 && isset(self::$moviesMap[$movieId][$lang]['title'])) {
            return self::$moviesMap[$movieId][$lang]['title'];
        }
        $guessedId = self::findMovieIdByTitle($defaultTitle);
        if ($guessedId > 0 && isset(self::$moviesMap[$guessedId][$lang]['title'])) {
            return self::$moviesMap[$guessedId][$lang]['title'];
        }
        return $defaultTitle;
    }

    public static function translateMovieDesc(?string $defaultDesc, int $movieId = 0): string {
        if (empty($defaultDesc)) return '';
        $lang = self::$currentLang;
        if ($lang === 'vi') return $defaultDesc;

        if ($movieId > 0 && isset(self::$moviesMap[$movieId][$lang]['synopsis'])) {
            return self::$moviesMap[$movieId][$lang]['synopsis'];
        }
        foreach (self::$moviesMap as $mid => $data) {
            if (isset($data[$lang]['synopsis'])) {
                if ($mid === 5 && (str_contains($defaultDesc, '73 tuổi') || str_contains($defaultDesc, '5 người con'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 6 && (str_contains($defaultDesc, 'Wade Wilson') || str_contains($defaultDesc, 'Wolverine'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 1 && (str_contains($defaultDesc, 'Mai') || str_contains($defaultDesc, 'Dương'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 2 && (str_contains($defaultDesc, 'Paul Atreides') || str_contains($defaultDesc, 'Arrakis'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 3 && (str_contains($defaultDesc, 'Po') || str_contains($defaultDesc, 'Thung Lũng Hòa Bình'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 4 && (str_contains($defaultDesc, 'Godzilla') || str_contains($defaultDesc, 'Kong'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 7 && (str_contains($defaultDesc, 'Exhuma') || str_contains($defaultDesc, 'pháp sư'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 8 && (str_contains($defaultDesc, 'Gru') || str_contains($defaultDesc, 'Minions'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 9 && (str_contains($defaultDesc, 'Conan') || str_contains($defaultDesc, 'Ran') || str_contains($defaultDesc, 'Kaitou Kid'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 10 && (str_contains($defaultDesc, 'Arthur Fleck') || str_contains($defaultDesc, 'Joker'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 11 && (str_contains($defaultDesc, 'Moana') || str_contains($defaultDesc, 'Maui'))) {
                    return $data[$lang]['synopsis'];
                }
                if ($mid === 12 && (str_contains($defaultDesc, 'Lucius') || str_contains($defaultDesc, 'Gladiator'))) {
                    return $data[$lang]['synopsis'];
                }
            }
        }
        return $defaultDesc;
    }

    public static function translatePromoTitle(?string $title): string {
        if (empty($title)) return '';
        $lang = self::$currentLang;
        if ($lang === 'vi') return $title;
        foreach (self::$promotionsMap as $code => $trans) {
            if (isset($trans[$lang]['title'])) {
                if (str_contains(mb_strtolower($title), 'thành viên') || str_contains(mb_strtolower($title), 'mới') || str_contains(mb_strtolower($title), 'cba50')) {
                    if ($code === 'WELCOME50') return $trans[$lang]['title'];
                }
                if (str_contains(mb_strtolower($title), 'thứ 4') || str_contains(mb_strtolower($title), 'đồng giá') || str_contains(mb_strtolower($title), 'happy')) {
                    if ($code === 'WED75K') return $trans[$lang]['title'];
                }
                if (str_contains(mb_strtolower($title), 'sinh viên') || str_contains(mb_strtolower($title), 'u22') || str_contains(mb_strtolower($title), 'học sinh')) {
                    if ($code === 'STUDENT20') return $trans[$lang]['title'];
                }
                if (str_contains(mb_strtolower($title), 'combo') || str_contains(mb_strtolower($title), 'bắp') || str_contains(mb_strtolower($title), 'f&b')) {
                    if ($code === 'COMBO10') return $trans[$lang]['title'];
                }
            }
        }
        return $title;
    }

    public static function translatePromoDesc(?string $desc): string {
        if (empty($desc)) return '';
        $lang = self::$currentLang;
        if ($lang === 'vi') return $desc;
        foreach (self::$promotionsMap as $code => $trans) {
            if (isset($trans[$lang]['description'])) {
                if (str_contains($desc, '50.000') || str_contains($desc, 'đăng ký tài khoản')) {
                    if ($code === 'WELCOME50') return $trans[$lang]['description'];
                }
                if (str_contains($desc, '75.000') || str_contains($desc, 'Thứ Tư')) {
                    if ($code === 'WED75K') return $trans[$lang]['description'];
                }
                if (str_contains($desc, '20%') || str_contains($desc, 'học sinh') || str_contains($desc, 'sinh viên')) {
                    if ($code === 'STUDENT20') return $trans[$lang]['description'];
                }
                if (str_contains($desc, '10%') || str_contains($desc, 'bắp')) {
                    if ($code === 'COMBO10') return $trans[$lang]['description'];
                }
            }
        }
        return $desc;
    }

    public static function translatePromotion(array $promo): array {
        $lang = self::$currentLang;
        if ($lang === 'vi') return $promo;

        $code = strtoupper(trim($promo['code'] ?? ''));
        if (isset(self::$promotionsMap[$code][$lang])) {
            $trans = self::$promotionsMap[$code][$lang];
            if (!empty($trans['title'])) $promo['title'] = $trans['title'];
            if (!empty($trans['description'])) $promo['description'] = $trans['description'];
        }

        return $promo;
    }

    private static array $foodsMap = [
        1 => [
            'en' => ['name' => 'Solo Cine Combo', 'description' => '1 Large sweet popcorn (60oz) + 1 Carbonated soft drink (32oz)'],
            'zh' => ['name' => '单人观影套餐', 'description' => '1份大桶甜爆米花 (60oz) + 1杯碳酸饮料 (32oz)'],
            'ja' => ['name' => 'ソロシネマコンボ', 'description' => 'Lサイズポップコーン (60oz) + 炭酸ドリンク (32oz)'],
            'hi' => ['name' => 'सोलो कॉम्बो', 'description' => '1 बड़ा मीठा पॉपकॉर्न (60oz) + 1 शीतल पेय (32oz)']
        ],
        2 => [
            'en' => ['name' => 'Couple Sweet Combo', 'description' => '1 Large cheese/caramel popcorn (60oz) + 2 Soft drinks (32oz)'],
            'zh' => ['name' => '情侣甜蜜套餐', 'description' => '1份大桶芝士/焦糖爆米花 (60oz) + 2杯碳酸饮料 (32oz)'],
            'ja' => ['name' => 'カップルスイートコンボ', 'description' => 'チーズ／キャラメルポップコーンL + ドリンク2杯 (32oz)'],
            'hi' => ['name' => 'कपल स्वीट कॉम्बो', 'description' => '1 बड़ा चीज़/कारमेल पॉपकॉर्न (60oz) + 2 शीतल पेय (32oz)']
        ],
        3 => [
            'en' => ['name' => 'Family Party Combo', 'description' => '2 Large popcorns of choice + 4 Soft drinks + 1 Potato chips'],
            'zh' => ['name' => '家庭欢聚套餐', 'description' => '2份大桶自选口味爆米花 + 4杯碳酸饮料 + 1份薯片小食'],
            'ja' => ['name' => 'ファミリーパーティーコンボ', 'description' => 'お好みLポップコーン2個 + ドリンク4杯 + ポテトスナック1個'],
            'hi' => ['name' => 'फैमिली पार्टी कॉम्बो', 'description' => '2 बड़े पसंदीदा पॉपकॉर्न + 4 शीतल पेय + 1 आलू चिप्स']
        ],
        4 => [
            'en' => ['name' => 'Special Cheese Popcorn', 'description' => 'Crunchy popcorn coated with rich aromatic cheese'],
            'zh' => ['name' => '特级芝士爆米花', 'description' => '酥脆爆米花裹上香浓浓郁芝士粉'],
            'ja' => ['name' => '特製チーズポップコーン', 'description' => '濃厚チーズをたっぷり絡めたサクサクポップコーン'],
            'hi' => ['name' => 'स्पेशल चीज़ पॉपकॉर्न', 'description' => 'स्वादिष्ट और सुगंधित पनीर की परत से ढका कुरकुरा पॉपकॉर्न']
        ],
        5 => [
            'en' => ['name' => 'Coca-Cola Zero Sugar (Large)', 'description' => 'Chilled refreshing Coca-Cola Zero Sugar 32oz'],
            'zh' => ['name' => '零度可口可乐 (大杯)', 'description' => '32oz 清爽冰镇无糖零度可口可乐'],
            'ja' => ['name' => 'コカ・コーラ ゼロシュガー (L)', 'description' => '32oz 冷たいコカ・コーラ ゼロシュガー'],
            'hi' => ['name' => 'कोका-कोला ज़ीरो शुगर (बड़ा)', 'description' => '32oz ठंडा ताज़ा कोका-कोला ज़ीरो शुगर']
        ]
    ];

    public static function translateFood(array $food): array {
        $lang = self::$currentLang;
        if ($lang === 'vi') return $food;

        $id = (int)($food['id'] ?? 0);
        if (isset(self::$foodsMap[$id][$lang])) {
            $trans = self::$foodsMap[$id][$lang];
            if (!empty($trans['name'])) $food['name'] = $trans['name'];
            if (!empty($trans['description'])) $food['description'] = $trans['description'];
        }

        return $food;
    }

    public static function translateFoodName(string $name, int $id = 0): string {
        $lang = self::$currentLang;
        if ($lang === 'vi') return $name;
        if ($id > 0 && isset(self::$foodsMap[$id][$lang]['name'])) {
            return self::$foodsMap[$id][$lang]['name'];
        }
        foreach (self::$foodsMap as $fid => $data) {
            if (isset($data[$lang]['name'])) {
                if ($fid === 1 && (str_contains($name, 'Solo') || str_contains($name, 'Bắp ngọt'))) return $data[$lang]['name'];
                if ($fid === 2 && (str_contains($name, 'Couple') || str_contains($name, 'Sweet'))) return $data[$lang]['name'];
                if ($fid === 3 && (str_contains($name, 'Party') || str_contains($name, 'Family'))) return $data[$lang]['name'];
                if ($fid === 4 && (str_contains($name, 'Phô mai') || str_contains($name, 'Cheese'))) return $data[$lang]['name'];
                if ($fid === 5 && (str_contains($name, 'Caramel') || str_contains($name, 'Caramen'))) return $data[$lang]['name'];
                if ($fid === 6 && (str_contains($name, 'Coca') || str_contains($name, 'Coke'))) return $data[$lang]['name'];
                if ($fid === 7 && (str_contains($name, 'Pepsi'))) return $data[$lang]['name'];
                if ($fid === 8 && (str_contains($name, 'Nước suối') || str_contains($name, 'Water'))) return $data[$lang]['name'];
            }
        }
        return $name;
    }

    public static function translatePointDescription(string $desc): string {
        $lang = self::$currentLang;
        if ($lang === 'vi') return $desc;

        if (preg_match('/Dùng\s+(\d+)\s+điểm\s+giảm\s+giá\s+cho\s+đơn\s+([A-Z0-9]+)/iu', $desc, $m)) {
            $pts = $m[1];
            $code = $m[2];
            return match($lang) {
                'en' => "Used $pts points discount for booking $code",
                'zh' => "订单 $code 抵扣 $pts 积分",
                'ja' => "予約 $code にて $pts ポイント利用",
                'hi' => "बुकिंग $code के लिए $pts पॉइंट्स की छूट का उपयोग किया",
                default => $desc
            };
        }

        if (preg_match('/Tích\s+điểm\s+từ\s+đơn\s+đặt\s+vé\s+([A-Z0-9]+)\s*\(\+(\d+)\s*điểm\)/iu', $desc, $m)) {
            $code = $m[1];
            $pts = $m[2];
            return match($lang) {
                'en' => "Earned points from booking $code (+$pts points)",
                'zh' => "订单 $code 获得积分 (+$pts 积分)",
                'ja' => "予約 $code よりポイント獲得 (+$pts pt)",
                'hi' => "बुकिंग $code से अर्जित पॉइंट्स (+$pts पॉइंट्स)",
                default => $desc
            };
        }

        if (str_contains($desc, 'đăng ký tài khoản') || str_contains($desc, '+50 điểm')) {
            return match($lang) {
                'en' => 'New member registration bonus (+50 points)',
                'zh' => '新会员注册奖励 (+50 积分)',
                'ja' => '新規会員登録ボーナス (+50 pt)',
                'hi' => 'नया सदस्य पंजीकरण बोनस (+50 पॉइंट्स)',
                default => $desc
            };
        }

        return $desc;
    }

    public static function formatDayLabel(int $daysFromToday, string $englishDay): string {
        $lang = self::$currentLang;
        if ($daysFromToday === 0) {
            return match($lang) {
                'en' => 'Today',
                'zh' => '今天',
                'ja' => '今日',
                'hi' => 'आज',
                default => 'Hôm nay'
            };
        }
        if ($daysFromToday === 1) {
            return match($lang) {
                'en' => 'Tomorrow',
                'zh' => '明天',
                'ja' => '明日',
                'hi' => 'कल',
                default => 'Ngày mai'
            };
        }
        $days = [
            'Monday' => ['vi' => 'Thứ Hai', 'en' => 'Mon', 'zh' => '周一', 'ja' => '月曜', 'hi' => 'सोमवार'],
            'Tuesday' => ['vi' => 'Thứ Ba', 'en' => 'Tue', 'zh' => '周二', 'ja' => '火曜', 'hi' => 'मंगलवार'],
            'Wednesday' => ['vi' => 'Thứ Tư', 'en' => 'Wed', 'zh' => '周三', 'ja' => '水曜', 'hi' => 'बुधवार'],
            'Thursday' => ['vi' => 'Thứ Năm', 'en' => 'Thu', 'zh' => '周四', 'ja' => '木曜', 'hi' => 'गुरुवार'],
            'Friday' => ['vi' => 'Thứ Sáu', 'en' => 'Fri', 'zh' => '周五', 'ja' => '金曜', 'hi' => 'शुक्रवार'],
            'Saturday' => ['vi' => 'Thứ Bảy', 'en' => 'Sat', 'zh' => '周六', 'ja' => '土曜', 'hi' => 'शनिवार'],
            'Sunday' => ['vi' => 'Chủ Nhật', 'en' => 'Sun', 'zh' => '周日', 'ja' => '日曜', 'hi' => 'रविवार']
        ];
        return $days[$englishDay][$lang] ?? $days[$englishDay]['vi'] ?? $englishDay;
    }
}

if (!function_exists('__')) {
    function __(string $key, array $replace = []): string {
        return Language::get($key, $replace);
    }
}

if (!function_exists('trans')) {
    function trans(string $key, array $replace = []): string {
        return Language::get($key, $replace);
    }
}
