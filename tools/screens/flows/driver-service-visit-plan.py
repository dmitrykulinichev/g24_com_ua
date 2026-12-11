"""
Сирі кадри плану СТО від персоналу (блог service-visit-plan, посібник /driver/service-visit): Головна з плашкою
плану → «+» → «СТО» (план зверху) → «Я на СТО» (факт прив'язується до плану).

    cd landing/tools/screens && CAPTURE_CLOCK=now python3 flows/driver-service-visit-plan.py [uk en ru]

Перед прогоном — план на поточне авто водія в кабінеті «Київ» (POST /service-visit-plans). Хто в кадрі — `CAST.md`.
Сценарій ВІДКРИВАЄ справжній заїзд за планом (не закриває — щоб у кабінеті було «на СТО»).

Попередній сценарій для довідки — сирі кадри сторінки «Заїзд на СТО» (/driver/service-visit) і меню «+»:
меню «+» → шторка «Заїзд на СТО» (заїхати) → «Я на СТО» → Головна з плашкою «На СТО з …» → «+» → «СТО»
(заїзд триває) → «Виїхав з СТО».

    cd landing/tools/screens && CAPTURE_CLOCK=now python3 flows/driver-service-visit.py [uk en ru] [--wait 3]
    node capture.mjs compose app-quickadd-menu app-service-visit-start app-service-visit-home app-service-visit-open

Хто в кадрі — `CAST.md`: Andrii Tkachenko (0791112299, тестовий код), парк «Київ», Passat KA1001AA.
У кадрі час із даних («На СТО з 00:10»), тож годинник статус-бару — справжній (`CAPTURE_CLOCK=now`), а `--wait N` —
хвилин між заїздом і кадром «заїзд триває» («Триває 3 хв», а не «щойно»). Сценарій ВІДКРИВАЄ й
ЗАКРИВАЄ справжній заїзд на проді (розділ недоступності «Київ», групи Telegram з функцією «Заїзди на СТО»), без
коментаря: adb не вводить кирилицю. Натискання — за текстом з `uiautomator dump`.
"""
import os, re, subprocess, sys, time

ADB = os.path.expanduser('~/Library/Android/sdk/platform-tools/adb')
CAPTURE = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), 'capture.mjs')
PKG = 'ua.com.g24'
LOCALES = {'uk': 'uk-UA', 'en': 'en-US', 'ru': 'ru-RU'}
TEXTS = {
    'uk': {'item': 'СТО', 'start': 'Я на СТО', 'finish': 'Виїхав з СТО', 'home': 'Головна'},
    'en': {'item': 'Service', 'start': 'At service', 'finish': 'Left service', 'home': 'Home'},
    'ru': {'item': 'СТО', 'start': 'Я на СТО', 'finish': 'Выехал с СТО', 'home': 'Главная'},
}
LANGUAGE_NAMES = {'uk': 'Українська', 'en': 'English', 'ru': 'Русский'}
FAB = (540, 2232)  # «+» по центру таббару


def adb(*args, timeout=30):
    try:
        return subprocess.run([ADB, *args], capture_output=True, text=True, timeout=timeout).stdout
    except subprocess.TimeoutExpired:
        return ''


def screen():
    """Тексти на екрані з центрами: [(text, x, y)]."""
    adb('shell', 'uiautomator', 'dump', '/sdcard/ui.xml', timeout=25)
    xml = adb('shell', 'cat', '/sdcard/ui.xml')
    return [(t, (int(x1) + int(x2)) // 2, (int(y1) + int(y2)) // 2)
            for t, x1, y1, x2, y2 in re.findall(r'text="([^"]+)"[^>]*bounds="\[(\d+),(\d+)\]\[(\d+),(\d+)\]"', xml)]


def find(text, tries=6):
    """Точний текст (у меню «+» є і «СТО», і довші підписи)."""
    for _ in range(tries):
        for t, x, y in screen():
            if t == text:
                return x, y
        time.sleep(2)
    sys.exit(f'на екрані немає «{text}»')


def tap(xy, wait=3):
    adb('shell', 'input', 'tap', str(xy[0]), str(xy[1]))
    time.sleep(wait)


def tap_text(text, wait=3):
    tap(find(text), wait)


def top_activity():
    return adb('shell', 'dumpsys', 'activity', 'activities').split('topResumedActivity', 1)[-1][:200]


def set_app_language(locale):
    """Мова застосунку — у його налаштуваннях (☰ → Налаштування → «Мова / Language»): вона переважає системну."""
    for _ in range(4):
        tap((72, 148), wait=3)
        hit = [(x, y) for t, x, y in screen() if t in ('Налаштування', 'Settings', 'Настройки')]
        if hit:
            tap(hit[0], wait=3)
            break
        time.sleep(3)
    else:
        sys.exit('не знайшов «Налаштування» в меню')
    for _ in range(4):  # дерево екрана інколи ще старе (Головна) — чекаємо налаштування
        row = [(x, y) for t, x, y in screen() if 'Language' in t]
        if row:
            break
        time.sleep(2)
    else:
        sys.exit('не знайшов рядок мови')
    tap((540, row[0][1]), wait=3)
    tap_text(LANGUAGE_NAMES[locale], wait=4)
    adb('shell', 'input', 'keyevent', '4')
    time.sleep(2)


def capture(shot, locale):
    if f'{PKG}/' not in top_activity():
        sys.exit(f'{shot}/{locale}: на передньому плані не Garage24')
    if 'NotificationRecord(' in adb('shell', 'dumpsys', 'notification', '--noredact'):
        sys.exit(f'{shot}/{locale}: на емуляторі є сповіщення — шторка → «Clear all», і знову')
    subprocess.run(['node', CAPTURE, 'app', shot, '--locale', locale], check=True)


for locale in [a for a in sys.argv[1:] if a in LOCALES] or ['uk']:
    T = TEXTS[locale]
    adb('shell', 'am', 'force-stop', PKG)
    adb('shell', 'monkey', '-p', PKG, '-c', 'android.intent.category.LAUNCHER', '1')
    time.sleep(15)
    set_app_language(locale)
    for attempt in range(4):
        adb('shell', 'cmd', 'locale', 'set-app-locales', PKG, '--locales', LOCALES[locale])
        adb('shell', 'am', 'force-stop', PKG)
        time.sleep(2)
        adb('shell', 'monkey', '-p', PKG, '-c', 'android.intent.category.LAUNCHER', '1')
        time.sleep(15)
        if any(t == T['home'] for t, _, _ in screen()):
            break
    else:
        sys.exit(f'{locale}: мова застосунку не змінилась')
    time.sleep(3)

    capture('service-visit-plan-home', locale)
    tap(FAB, wait=2)
    tap_text(T['item'], wait=5)
    capture('service-visit-plan-sheet', locale)
    tap_text(T['start'], wait=6)  # факт прив'язується до плану
