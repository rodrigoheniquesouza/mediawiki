<?php

namespace MediaWiki\Tests\Parser;

use MediaWiki\MainConfigNames;
use MediaWiki\Parser\Parser;
use MediaWiki\Parser\ParserOptions;
use MediaWiki\Title\Title;
use MediaWiki\User\User;
use MediaWikiIntegrationTestCase;

/**
 * Integration tests for refactored Parser methods: braceSubstitution and finalizeHeadings.
 *
 * @group Database
 * @covers \MediaWiki\Parser\Parser::braceSubstitution
 * @covers \MediaWiki\Parser\Parser::finalizeHeadings
 * @covers \MediaWiki\Parser\Parser::finalizeSingleHeading
 * @covers \MediaWiki\Parser\Parser::finalizeHeadingToc
 * @covers \MediaWiki\Parser\Parser::handleBraceSubst
 * @covers \MediaWiki\Parser\Parser::handleBraceVariable
 * @covers \MediaWiki\Parser\Parser::handleBraceMsgPrefixes
 * @covers \MediaWiki\Parser\Parser::handleBraceParserFunction
 * @covers \MediaWiki\Parser\Parser::handleBraceTemplateResolution
 * @covers \MediaWiki\Parser\Parser::handleBraceTemplateLoading
 * @covers \MediaWiki\Parser\Parser::handleBracePostProcessing
 */
class ParserRefactoredMethodsTest extends MediaWikiIntegrationTestCase {

	private Parser $parser;
	private ParserOptions $options;

	protected function setUp(): void {
		parent::setUp();

		$this->setUserLang( 'en' );
		$this->overrideConfigValues( [
			MainConfigNames::ShowExceptionDetails => true,
			MainConfigNames::CleanSignatures => true,
			MainConfigNames::LanguageCode => 'en',
		] );

		$services = $this->getServiceContainer();
		$contLang = $services->getContentLanguage();

		$this->options = ParserOptions::newFromUserAndLang( new User, $contLang );
		$this->options->setTemplateCallback( [ self::class, 'statelessFetchTemplate' ] );

		$this->parser = $services->getParserFactory()->create();
	}

	public static function statelessFetchTemplate( $title, $parser = false ) {
		$text = 'Content of ' . $title->getFullText();
		return [
			'text' => $text,
			'finalTitle' => $title,
			'deps' => [],
		];
	}

	public function testBasicTemplateExpansion(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse( "{{Foo}}", $title, $this->options );
		$this->assertStringContainsString(
			'Content of Template:Foo',
			$output->getContentHolderText()
		);
	}

	public function testTemplateWithNamedParameter(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse( "{{Foo|name=value}}", $title, $this->options );
		$this->assertStringContainsString(
			'Content of Template:Foo',
			$output->getContentHolderText()
		);
	}

	public function testTemplateWithPositionalParameter(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse( "{{Foo|param1}}", $title, $this->options );
		$this->assertStringContainsString(
			'Content of Template:Foo',
			$output->getContentHolderText()
		);
	}

	public function testTemplateWithMultipleParameters(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse( "{{Foo|a|b|c}}", $title, $this->options );
		$this->assertStringContainsString(
			'Content of Template:Foo',
			$output->getContentHolderText()
		);
	}

	public function testTemplateExpansionInPreprocess(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->preprocess( "{{Foo}}", $title, $this->options );
		$this->assertStringContainsString( 'Content of Template:Foo', $output );
	}

	public function testMagicWordNotoc(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse( "__NOTOC__\n== Heading ==\nContent", $title, $this->options );
		$this->assertStringNotContainsString( 'toc', $output->getContentHolderText() );
	}

	public function testMagicWordForcetoc(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse(
			"__FORCETOC__\n== Heading ==\nContent",
			$title,
			$this->options
		);
		$this->assertStringContainsString( 'toc', $output->getContentHolderText() );
	}

	public function testHeadingLevels(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse(
			"= H1 =\n== H2 ==\n=== H3 ===\n==== H4 =====",
			$title,
			$this->options
		);
		$html = $output->getContentHolderText();
		$this->assertStringContainsString( '>H1<', $html );
		$this->assertStringContainsString( '>H2<', $html );
		$this->assertStringContainsString( '>H3<', $html );
		$this->assertStringContainsString( '>H4<', $html );
	}

	public function testHeadingWithHtmlFormatting(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse(
			"== Heading with ''italic'' and '''bold''' ==",
			$title,
			$this->options
		);
		$html = $output->getContentHolderText();
		$this->assertStringContainsString( 'Heading with', $html );
		$this->assertStringContainsString( '<i>italic</i>', $html );
		$this->assertStringContainsString( '<b>bold</b>', $html );
	}

	public function testMultipleHeadings(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse(
			"== First ==\nContent one\n== Second ==\nContent two\n== Third ==\nContent three",
			$title,
			$this->options
		);
		$html = $output->getContentHolderText();
		$this->assertStringContainsString( '>First<', $html );
		$this->assertStringContainsString( '>Second<', $html );
		$this->assertStringContainsString( '>Third<', $html );
	}

	public function testHeadingEditSectionLink(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse( "== Editable Heading ==", $title, $this->options );
		$html = $output->getContentHolderText();
		$this->assertStringContainsString( 'edit', $html );
	}

	public function testNoEditSectionWithMagicWord(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse(
			"__NOEDITSECTION__\n== No Edit ==\nContent",
			$title,
			$this->options
		);
		$html = $output->getContentHolderText();
		$this->assertStringNotContainsString( 'editsection', $html );
	}

	public function testNewSectionLinkMagicWord(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse(
			"__NEWSECTIONLINK__\n== Section ==\nContent",
			$title,
			$this->options
		);
		$this->assertTrue( $output->isNewSection() );
	}

	public function testNoNewSectionLinkMagicWord(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse(
			"__NONEWSECTIONLINK__\n== Section ==\nContent",
			$title,
			$this->options
		);
		$this->assertTrue( $output->hideNewSection() );
	}

	public function testBraceSubstitutionWithEmptyTitle(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse( "{{}}", $title, $this->options );
		$this->assertStringContainsString( '{{}}', $output->getContentHolderText() );
	}

	public function testNestedTemplateCalls(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse( "{{Foo|{{Bar}}}}", $title, $this->options );
		$html = $output->getContentHolderText();
		$this->assertStringContainsString( 'Template:Foo', $html );
		$this->assertStringContainsString( 'Template:Bar', $html );
	}

	public function testSectionNumbersAssignedCorrectly(): void {
		$title = Title::newFromText( __FUNCTION__ );
		$output = $this->parser->parse(
			"== A ==\nContent A\n=== A.1 ===\nContent A.1\n== B ==\nContent B",
			$title,
			$this->options
		);
		$sections = $output->getSections();
		$this->assertCount( 3, $sections );
		$this->assertSame( '1', $sections[0]['index'] );
		$this->assertSame( '2', $sections[1]['index'] );
		$this->assertSame( '3', $sections[2]['index'] );
	}
}
