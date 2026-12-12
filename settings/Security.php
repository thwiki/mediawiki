<?php

# Protect against web entry

if (!defined('MEDIAWIKI')) {
	exit;
}

require_once "$IP/settings/secrets/Security.php";

## 强制使用HTTPS
$wgForceHTTPS = true;

## 只在HTTPS时传送Cookie
$wgCookieSecure = true;

## 只在同域名时传送Cookie
$wgCookieSameSite = 'Lax';

## 禁止在IFRAME中嵌入编辑页面
$wgEditPageFrameOptions = false;

## 关闭输出压缩，压缩改由NGINX完成
$wgDisableOutputCompression = true;

## 允许Schema更新
$wgAllowSchemaUpdates = true;

## 预防漏洞
$wgWhitelistRead = [];
$wgWhitelistReadRegexp = [];

# 跨站AJAX域名白名单
$wgCrossSiteAJAXdomains = ['test.thwiki.cc', 'tool.thwiki.cc', 'touhou.cd', 'cd.thwiki.cc', 'cdtest.thwiki.cc', 'cd.lilywhite.cc', 'book.lilywhite.cc'];

// [2026-12-02] 匿名用户限制访问高消耗页面（旧版本 oldid / 差异 diff / 历史 history）
// BeforeInitialize 返回 false 即中止 action；数据：oldid+diff 39 万/日=56% 流量，82% 无 referer 爬虫
// 登录页放行，避免 returnto 回跳成环
$wgHooks['BeforeInitialize'][] = static function ( $title, $unused, $output, $user, $request ) {
	if ( $user->getId() !== 0 || $request->getMethod() !== 'GET' ) {
		return true;
	}
	if ( $title !== null && $title->isSpecial( 'UserLogin' ) ) {
		return true;
	}
	$oldid = (int)$request->getVal( 'oldid', 0 );
	$diff = (int)$request->getVal( 'diff', 0 );
	$action = $request->getVal( 'action', 'view' );
	if ( !$oldid && !$diff && $action !== 'history' ) {
		return true;
	}
	$params = [];
	if ( $title !== null ) {
		$params['returnto'] = $title->getPrefixedText();
	}
	if ( $oldid ) {
		$params['returntooldid'] = $oldid;
	} elseif ( $diff ) {
		$params['returntodiff'] = $diff;
	}
	$output->redirect( SpecialPage::getTitleFor( 'UserLogin' )->getLocalURL( $params ) );
	return false;
};

// 测试站：关闭操作重新验证（默认会要求编辑 userjs/css 站点 js/css 时重新认证）
// 2026-12-12 测试站专用，生产站不带此配置
$wgReauthenticateForActions = [];
