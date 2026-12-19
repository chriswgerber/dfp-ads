<?php
class Test_DFP_Ads_Import extends WP_UnitTestCase {
	public function test_csv_code_with_and_without_utf8_bom() {
		$form = new \DFP_Ads\Admin\Import_Form();
		foreach ( array( '#Code', '"#Code"', "\xEF\xBB\xBF#Code", "\xEF\xBB\xBF\"#Code\"" ) as $header ) {
			$file = tempnam( sys_get_temp_dir(), 'dfp' );
			file_put_contents( $file, $header . ",Name,Sizes\r\nexample,Example,300x250\r\n" );
			ob_start();
			$form->prepare_data( $file );
			$html = ob_get_clean();
			unlink( $file );
			$rows = get_transient( 'import_data' );
			delete_transient( 'import_data' );
			$row = reset( $rows );
			$this->assertSame( 'example', $row['#Code'] );
			$this->assertContains( 'value="example"', $html );
		}
	}
}
