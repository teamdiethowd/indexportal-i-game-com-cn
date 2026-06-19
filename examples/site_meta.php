<?php
/**
 * 站点元信息管理 - 示例模块
 * 提供站点基本信息存储与描述生成功能
 */

class SiteMeta
{
    /**
     * 站点元数据数组
     * @var array
     */
    private $metaData;

    /**
     * 构造函数：初始化默认元数据
     */
    public function __construct()
    {
        $this->metaData = [
            'site_name'        => '爱游戏门户',
            'site_url'         => 'https://indexportal-i-game.com.cn',
            'description'      => '专注于爱游戏综合资讯与资源分享',
            'keywords'         => ['爱游戏', '游戏门户', '游戏资讯'],
            'author'           => 'Meta Team',
            'language'         => 'zh-CN',
            'version'          => '1.0.0',
            'creation_date'    => '2025-01-01',
            'last_updated'     => '2025-03-15'
        ];
    }

    /**
     * 设置或更新元数据项
     * @param string $key   键名
     * @param mixed  $value 值
     */
    public function setMeta($key, $value)
    {
        $this->metaData[$key] = $value;
    }

    /**
     * 获取指定元数据项
     * @param  string $key     键名
     * @param  mixed  $default 默认值
     * @return mixed
     */
    public function getMeta($key, $default = null)
    {
        return array_key_exists($key, $this->metaData) ? $this->metaData[$key] : $default;
    }

    /**
     * 获取全部元数据
     * @return array
     */
    public function getAllMeta()
    {
        return $this->metaData;
    }

    /**
     * 生成简短的站点描述文本
     * 格式：站点名称 - 描述 (关键词)
     * @return string HTML转义后的描述字符串
     */
    public function generateShortDescription()
    {
        $name        = $this->escapeHtml($this->getMeta('site_name', '未知站点'));
        $description = $this->escapeHtml($this->getMeta('description', ''));
        $keywordsArr = $this->getMeta('keywords', []);
        $keywordsStr = $this->escapeHtml(implode(', ', $keywordsArr));

        $parts = [$name];
        if (!empty($description)) {
            $parts[] = $description;
        }
        if (!empty($keywordsStr)) {
            $parts[] = $keywordsStr;
        }

        return implode(' - ', $parts);
    }

    /**
     * 生成带链接的HTML描述块
     * @return string
     */
    public function renderHtmlBlock()
    {
        $name       = $this->escapeHtml($this->getMeta('site_name', ''));
        $url        = $this->escapeHtml($this->getMeta('site_url', '#'));
        $desc       = $this->escapeHtml($this->getMeta('description', ''));
        $keywords   = $this->getMeta('keywords', []);
        $escapedKw  = array_map([$this, 'escapeHtml'], $keywords);

        $html = '<div class="site-meta-block">' . "\n";
        $html .= '  <h2>' . $name . '</h2>' . "\n";
        $html .= '  <p>网址：<a href="' . $url . '" target="_blank">' . $url . '</a></p>' . "\n";
        $html .= '  <p>描述：' . $desc . '</p>' . "\n";
        $html .= '  <p>关键词：' . implode('、', $escapedKw) . '</p>' . "\n";
        $html .= '</div>' . "\n";

        return $html;
    }

    /**
     * 简单HTML转义
     * @param  string $data
     * @return string
     */
    private function escapeHtml($data)
    {
        return htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

// === 使用示例 ===
$meta = new SiteMeta();

// 可以自定义覆盖
$meta->setMeta('keywords', ['爱游戏', '游戏攻略', '评测']);
$meta->setMeta('description', '提供最新爱游戏动态与深度内容');

echo "简短描述：\n";
echo $meta->generateShortDescription() . "\n\n";

echo "HTML块输出：\n";
echo $meta->renderHtmlBlock() . "\n";

echo "完整元数据：\n";
print_r($meta->getAllMeta());