<?php
/** Ukrainian (українська)
 * 
 * See the qqq 'language' for message documentation incl. usage of parameters
 * To improve a translation please visit https://translatewiki.net
 *
 * @ingroup Language
 * @file
 *
 * @author Andriy.v
 * @author DDPAT
 * @author Flominator
 * @author Gucci Mane Burrr
 * @author Ice bulldog
 * @author Ignatgg
 * @author IxI JOKER IxI
 * @author KEL
 * @author Microcell
 * @author Movses
 * @author MuratTheTurkish
 * @author Od1n
 * @author Olvin
 * @author Piramidion
 * @author Prima klasy4na
 * @author Sakura286
 * @author Ата
 * @author Тест
 */

$messages['January'] = 'січня';
$messages['February'] = 'лютого';
$messages['March'] = 'березня';
$messages['April'] = 'квітня';
$messages['May'] = 'травня';
$messages['June'] = 'червня';
$messages['July'] = 'липня';
$messages['August'] = 'серпня';
$messages['September'] = 'вересня';
$messages['October'] = 'жовтня';
$messages['November'] = 'листопада';
$messages['December'] = 'грудня';
$messages['ui_lang'] = 'Мова відображення';
$messages['lang'] = 'Мова';
$messages['project'] = 'Проєкт';
$messages['project_example'] = 'wikipedia, wikisource, wikimedia, wikidata, …';
$messages['tld'] = 'Домен';
$messages['tld_example'] = 'org, com, net, …';
$messages['article'] = 'Сторінка';
$messages['needle'] = 'Знайти';
$messages['skipversions'] = 'Завжди пропускати X версій';
$messages['ignorefirst'] = 'Не враховувати перші X версій';
$messages['limit'] = 'Версії для перевірки';
$messages['start_date'] = 'Дата початку';
$messages['date_format'] = 'DD MM YYYY';
$messages['revision_date_format'] = '%H:%M, %d %B %Y';
$messages['order'] = 'Порядок';
$messages['newest_first'] = 'спочатку новіші';
$messages['oldest_first'] = 'спочатку старіші';
$messages['binary_search_inverse'] = 'Пошук видаленого тексту (тільки двійковий)';
$messages['search_method'] = 'Метод пошуку';
$messages['binary'] = 'двійковий';
$messages['binary_in_wp'] = 'https://uk.wikipedia.org/wiki/Двійковий_пошук';
$messages['linear'] = 'лінійний';
$messages['interpolated'] = 'двійковий (швидше, якщо багато версій)';
$messages['ignore_minors'] = 'Не враховувати незначні зміни (у розробці)';
$messages['force_wikitags'] = 'Провести пошук вікітексту';
$messages['from_url'] = 'з посилання';
$messages['paste_url'] = 'Будь ласка, вставте посилання на сторінку MediaWiki';
$messages['no_valid_url'] = 'Це некоректне MediaWiki-посилання';
$messages['start'] = 'Почати';
$messages['reset'] = 'Скинути';
$messages['manual'] = 'Інструкція';
$messages['contact'] = 'Зв\'язок';
$messages['source_code'] = 'Вихідний код на GitHub';
$messages['get_less_versions'] = 'При пошуку може бути видано __NUMREVISIONS__ версій за раз. У цілях захисту серверу, за один виклик допускається не більше __ALLOWEDREVISIONS__ версій. Будь ласка, змініть налаштування або використовуйте двійковий режим пошуку!';
$messages['wrong_skips'] = 'Неправильні налаштування: якщо перші __VERSIONSTOSKIP__ версії будуть пропускаються, тоді жодна з __VERSIONSTOSEARCH__ версій для пошуку не буде оброблена.';
$messages['search_in_progress_text'] = 'Ведеться пошук <b>_NEEDLE_</b> в історії версій _ARTICLELINK_ як звичайного тексту';
$messages['search_in_progress_wikitags'] = 'Ведеться пошук <b>_NEEDLE_</b> в історії версій _ARTICLELINK_ як вікітексту';
$messages['no_differences'] = 'Не знайдено відмінностей між обраними версіями.';
$messages['inverse_restart'] = 'Не знайдено вставки чи вилучення. Можливо, шуканий текст вставлено пізніше?';
$messages['inverse_stuck'] = 'У цих _NUMBEROFVERSIONS_ версіях не виявлено вставки або вилучення. Можливо, шукана фраза була вилучена раніше?';
$messages['inverse_earliest'] = 'Пошук у попередніх версіях';
$messages['first_version'] = 'Зміна мала відбутися в першій чи останній версії?';
$messages['first_version_present'] = '__NEEDLE__ уже була присутня у найстаршій версії, знайденій починаючи з __REVISIONLINK__.';
$messages['latest_version_present'] = '__NEEDLE__ уже була присутня у найновішій версії, знайденій починаючи з __REVISIONLINK__.';
$messages['earlier_versions_available'] = 'Вірогідно, є старіші версії.';
$messages['execution_time'] = 'Час виконання: _EXECUTIONTIME_ секунд';
$messages['versions_found'] = 'Знайдено _NUMBEROFVERSIONS_ версії';
$messages['please_wait'] = 'Будь ласка, зачекайте…';
$messages['binary_test'] = 'Порівняння відмінностей _FIRSTDATEVERSION_ між _FIRSTNUMBER_ і _SECONDNUMBER_ при переході з _SOURCENUMBER_:';
$messages['dead_end'] = 'Глухий кут (можливо, зумовлений відкотами чи війною редагувань)';
$messages['once_more'] = 'Ще раз, з почуттям:';
$messages['delete_from_here'] = 'Видалені _NUMBEROFVERSIONS_ більш ранніх версій, оскільки вилучення мало бути здійснене пізніше';
$messages['delete_until_here'] = 'Видалені _NUMBEROFVERSIONS_ більш пізніх версій, оскільки вставка мала бути здійснена раніше';
$messages['binary_enough'] = 'Виконано достатньо спроб, історія статті заплуталась. Будь ласка, змініть які-небудь параметри.';
$messages['insertion_found'] = 'Вставку знайдено між LEFT_VERSION і RIGHT_VERSION';
$messages['deletion_found'] = 'Видалення знайдено між LEFT_VERSION і RIGHT_VERSION';
$messages['here'] = 'тут';
$messages['help_translating'] = 'Допоможіть перекласти на translatewiki.net';
$messages['start_here'] = 'Почати пошук звідси';
$messages['too_much_versions'] = 'Ви досягнули ліміту запитів по кількості версій: __VERSIONLIMIT__. Будь ласка, спробуйте ще раз за __WAITMINUTES__ хвилин або використовуйте двійковий режим. Перепрошуємо за незручності.';
$messages['not_found_at_all'] = 'За вашим запитом нічого не знайдено. Перевірте правильність налаштувань і спробуйте знову.';
$messages['page_not_found'] = 'Сторінку не знайдено в цій вікі. Перевірте назву сторінки, мову, проєкт і домен.';
$messages['discovery_failed'] = 'Не вдалося визначити налаштування цієї вікі. Перевірте URL-адресу та спробуйте ще раз.';
$messages['history_unavailable'] = 'Не вдалося отримати історію редагувань цієї вікі. Будь ласка, спробуйте пізніше.';
