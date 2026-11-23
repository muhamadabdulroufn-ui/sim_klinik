"""
parse_docx.py
Deterministic script to parse text and structure from .docx files without third-party dependencies,
extracting XML content directly using standard zipfile and xml.etree.ElementTree.

Usage:
    python execution/parse_docx.py --input "dokumen&referensi/DPPL_SIM_KLINIK.docx" --output ".tmp/dppl_summary.txt"
"""

import sys
import os
import zipfile
import xml.etree.ElementTree as ET
import argparse

def extract_text_from_docx(docx_path: str) -> str:
    """Extract plain text from word/document.xml inside a .docx archive."""
    if not os.path.exists(docx_path):
        raise FileNotFoundError(f"File not found: {docx_path}")

    with zipfile.ZipFile(docx_path, 'r') as docx_zip:
        if 'word/document.xml' not in docx_zip.namelist():
            raise ValueError(f"Invalid docx file structure: {docx_path}")
        
        xml_content = docx_zip.read('word/document.xml')
        root = ET.fromstring(xml_content)
        
        # Word XML namespace for text elements
        ns = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
        
        paragraphs = []
        for p in root.findall('.//w:p', ns):
            texts = [node.text for node in p.findall('.//w:t', ns) if node.text]
            if texts:
                paragraphs.append(''.join(texts))
            else:
                paragraphs.append('')
                
        return '\n'.join(paragraphs)

def main():
    parser = argparse.ArgumentParser(description="Extract text from .docx file.")
    parser.add_argument("--input", required=True, help="Path to the input .docx file")
    parser.add_argument("--output", help="Optional path to output text file")
    
    args = parser.parse_args()
    
    text = extract_text_from_docx(args.input)
    
    if args.output:
        os.makedirs(os.path.dirname(args.output), exist_ok=True)
        with open(args.output, 'w', encoding='utf-8') as f:
            f.write(text)
        print(f"Successfully extracted {len(text)} characters to {args.output}")
    else:
        # Print first 1000 characters preview
        print(text[:1000])

if __name__ == "__main__":
    main()

