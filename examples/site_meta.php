<?php

/**
 * 站点元信息管理
 * 提供站点基本描述与关键词提取功能
 */

$siteInfo = [
    'title'        => '麻将胡了 · 娱乐天地',
    'url'          => 'https://index-ssl-mahjong.com',
    'description'  => '在线麻将胡了娱乐平台，提供多种经典麻将玩法与实时对战体验。',
    'keywords'     => ['麻将', '胡了', '麻将胡了', '在线麻将', '棋牌游戏'],
    'author'       => 'Mahjong Team',
    'version'      => '2.1.0',
    'language'     => 'zh-CN',
    'charset'      => 'UTF-8',
    'robots'       => 'index, follow',
    'created'      => '2024-01-10',
    'updated'      => '2025-03-15',
];

/**
 * 生成简短描述文本
 *
 * 从站点元信息中提取关键内容，拼接一段简短描述。
 * 若提供额外关键词，将优先用于展示。
 *
 * @param array  $meta       站点元信息数组
 * @param string $extraKw    附加关键词（可选）
 * @return string            描述文本
 */
function generateMetaDescription(array $meta, string $extraKw = ''): string
{
    $title = $meta['title'] ?? '默认站点';
    $desc  = $meta['description'] ?? '';
    $url   = $meta['url'] ?? '';

    $kwList = $meta['keywords'] ?? [];
    if (!empty($extraKw)) {
        array_unshift($kwList, $extraKw);
    }
    $kwStr = implode('、', array_slice($kwList, 0, 4));

    $parts = [];
    if (!empty($title)) {
        $parts[] = $title;
    }
    if (!empty($desc)) {
        $parts[] = $desc;
    }
    if (!empty($kwStr)) {
        $parts[] = '关键词：' . $kwStr;
    }
    if (!empty($url)) {
        $parts[] = '官网：' . $url;
    }

    return implode(' | ', $parts);
}

/**
 * 输出安全转义后的描述 HTML
 *
 * @param string $desc 描述文本
 * @return void
 */
function renderMetaDescription(string $desc): void
{
    echo '<meta name="description" content="' . htmlspecialchars($desc, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '" />' . "\n";
}

// 示例：基于站点信息生成描述文本
$defaultDescription = generateMetaDescription($siteInfo);
renderMetaDescription($defaultDescription);

// 额外示例：使用附加关键词生成另一段描述
$customDescription = generateMetaDescription($siteInfo, '麻将胡了');
echo '<!-- ' . htmlspecialchars($customDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8') . ' -->' . "\n";