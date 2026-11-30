<?php
/** Korean (한국어)
 * 
 * See the qqq 'language' for message documentation incl. usage of parameters
 * To improve a translation please visit https://translatewiki.net
 *
 * @ingroup Language
 * @file
 *
 * @author Flominator
 * @author Hym411
 * @author Klutzy
 * @author Kurousagi
 * @author Kwj2772
 * @author MuratTheTurkish
 * @author Od1n
 * @author Revi
 * @author Sakura286
 * @author Tensama0415
 * @author YeBoy371
 * @author Ykhwong
 * @author 그냥기여자
 * @author 아라
 */

$messages['January'] = '1월';
$messages['February'] = '2월';
$messages['March'] = '3월';
$messages['April'] = '4월';
$messages['May'] = '5월';
$messages['June'] = '6월';
$messages['July'] = '7월';
$messages['August'] = '8월';
$messages['September'] = '9월';
$messages['October'] = '10월';
$messages['November'] = '11월';
$messages['December'] = '12월';
$messages['ui_lang'] = '표시 언어';
$messages['lang'] = '언어';
$messages['lang_example'] = 'ko, commons, www, …';
$messages['project'] = '프로젝트';
$messages['project_example'] = 'wikipedia, wikisource, wikimedia, wikidata, …';
$messages['tld'] = '도메인';
$messages['tld_example'] = 'org, com, net, …';
$messages['article'] = '문서';
$messages['needle'] = '검색어';
$messages['skipversions'] = '항상 몇 판을 건너뛰기';
$messages['ignorefirst'] = '처음 몇 판을 무시';
$messages['limit'] = '확인할 판의 개수';
$messages['start_date'] = '시작할 날짜';
$messages['date_format'] = 'YYYY년 MM월 DD일';
$messages['revision_date_format'] = '%Y년 %B월 %d일 %H:%M';
$messages['order'] = '순서';
$messages['newest_first'] = '최신 먼저';
$messages['oldest_first'] = '최초 먼저';
$messages['binary_search_inverse'] = '제거할 텍스트를 찾음 (이진 검색만)';
$messages['search_method'] = '검색 방법';
$messages['binary'] = '이진 검색';
$messages['binary_in_wp'] = 'https://ko.wikipedia.org/wiki/이진_검색_알고리즘';
$messages['linear'] = '순차 검색';
$messages['interpolated'] = '이진 (많은 버전에 대해 빠름)';
$messages['ignore_minors'] = '사소한 편집을 무시 (실험 중)';
$messages['force_wikitags'] = '위키텍스트 강제 검색';
$messages['from_url'] = 'url에서';
$messages['paste_url'] = 'url을 미디어위키 페이지로 붙여넣어 주십시오';
$messages['no_valid_url'] = '유효한 미디어위키 url이 없습니다';
$messages['start'] = '시작';
$messages['reset'] = '초기화';
$messages['manual'] = '사용법';
$messages['manual_link'] = 'https://en.wikipedia.org/wiki/User:Flominator/WikiBlame';
$messages['contact'] = '연락하기';
$messages['contact_link'] = 'https://de.wikipedia.org/wiki/Benutzer Diskussion:Flominator/WikiBlame';
$messages['source_code'] = 'GitHub 소스 코드';
$messages['get_less_versions'] = '검색 한 번에 __NUMREVISIONS__ 판을 검색할 수 있습니다. 서버를 보호하기 위해서는 호출할 때마다 __ALLOWEDREVISIONS__에 대해 검색만 허용합니다. 설정을 바꾸거나 이진으로 검색 방식을 바꾸십시오!';
$messages['wrong_skips'] = '설정이 잘못됨: 처음 __VERSIONTOSKIP__개 판을 넘어가도록 하면 __VERSIONTOSEARCH__개의 판 중 검색될 판이 없습니다.';
$messages['search_in_progress_text'] = '_ARTICLELINK_의 문서 역사를 일반 텍스트로 "<b>_NEEDLE_</b>"에 대해 검색하는 중입니다';
$messages['search_in_progress_wikitags'] = '_ARTICLELINK_의 문서 역사를 위키 텍스트로 "<b>_NEEDLE_</b>"에 대해 검색하는 중입니다';
$messages['no_differences'] = '검색된 판에서 찾은 차이가 없습니다.';
$messages['inverse_restart'] = '추가되거나 제거된 내용을 발견하지 못했습니다. 검색 항목을 나중에 추가하셨나요?';
$messages['inverse_stuck'] = '이 _NUMBEROFVERSIONS_개의 판에서 추가나 제거를 찾을 수 없습니다. 과거에 검색 항목이 지워졌습니까?';
$messages['inverse_earliest'] = '이전 판에서 검색';
$messages['first_version'] = '바뀜이 첫 판이나 최신 판에서 일어나야 합니까?';
$messages['first_version_present'] = '__NEEDLE__은 이미 __REVISIONLINK__에서 기간동안 검색된 최초 판에 존재합니다.';
$messages['latest_version_present'] = '__NEEDLE__은 이미 __REVISIONLINK__에서 기간동안 검색된 최근 판에 존재합니다.';
$messages['earlier_versions_available'] = '아마도 더 이전의 판이 있을 것입니다.';
$messages['execution_time'] = '실행 시간: _EXECUTIONTIME_초';
$messages['versions_found'] = '판 _NUMBEROFVERSIONS_개를 찾았습니다';
$messages['please_wait'] = '기다려 주세요 …';
$messages['binary_test'] = '_SOURCENUMBER_에서 _FIRSTNUMBER_번과 _SECONDNUMBER_번 사이의 _FIRSTDATEVERSION_ 버전의 차이를 비교하는 중:';
$messages['dead_end'] = '일부 막다른 문서를 잡았습니다 (아마도 되돌리기에 의해 발생하거나 편집 분쟁이 있을 것입니다)';
$messages['once_more'] = '느낌대로 한 번 더:';
$messages['delete_from_here'] = '삭제가 나중에 수행된 것이 틀림없기 때문에 이전 판 _NUMBEROFVERSIONS_개를 삭제하고 있습니다';
$messages['delete_until_here'] = '추가가 나중에 수행된 것이 틀림없기 때문에 이후 판 _NUMBEROFVERSIONS_개를 삭제하고 있습니다';
$messages['binary_enough'] = '수행할 충분히 다시 시도했지만 문서 역사가 꽤 엉망진창입니다. 일부 설정을 바꿔보십시오.';
$messages['insertion_found'] = 'LEFT_VERSION과 RIGHT_VERSION 사이에 추가되었음';
$messages['deletion_found'] = 'LEFT_VERSION 버전과 RIGHT_VERSION 버전 사이에서 삭제됨';
$messages['here'] = '여기';
$messages['help_translating'] = 'translatewiki.net에서 번역 돕기';
$messages['start_here'] = '여기서부터 검색';
$messages['too_much_versions'] = '__VERSIONLIMIT__ 버전의 쿼리 한도에 도달했습니다. __WAITMINUTES__분 후에 다시 시도하거나 이진 검색으로 전환하시기 바랍니다. 불편을 끼쳐 드려 죄송합니다.';
$messages['not_found_at_all'] = '검색어를 전혀 찾을 수 없습니다. 설정을 확인하고 다시 시도하세요.';
$messages['page_not_found'] = '이 문서를 위키에서 발견하지 못했습니다. 문서 이름, 언어, 프로젝트 및 도메인을 확인하세요.';
$messages['discovery_failed'] = '이 위키의 설정을 발견할 수 없었습니다. URL를 확인하고 다시 시도해 보세요.';
$messages['history_unavailable'] = '위키의 편집 역사를 가져올 수 없었습니다. 나중에 다시 시도해 보세요.';
