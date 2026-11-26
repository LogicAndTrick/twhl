import {
    Parser,
    ParserConfiguration,
    INodeProcessor,
    INode,
    UnprocessablePlainTextNode,
    PlainTextNode,
    ParseData,
    SmiliesProcessor,
    HtmlNode,
} from '@logicandtrick/twhl-wikicode-parser';

const config = ParserConfiguration.Twhl(window.location.origin);

if (import.meta.env.DEV) {
    const sp = config.Processors.find((x) => x instanceof SmiliesProcessor);
    if (sp) sp.UrlFormatString = 'http://twhl/images/smilies/{0}.png';
}

class LineMarkerNode implements INode {
    get Line(): number {
        return this.node.Line;
    }
    get Column(): number {
        return this.node.Column;
    }
    private node: INode;
    private isBlock: boolean;
    constructor(isBlock: boolean, node: INode) {
        this.isBlock = isBlock;
        this.node = node;
    }
    ToHtml(): string {
        const isBlock = this.isBlock;
        const tag = isBlock ? 'div' : 'mark';
        const cls = isBlock ? 'marker-block' : 'marker-inline';
        const start = `<${tag} class="line-column-marker ${cls}" data-line="${this.node.Line}" data-column="${this.node.Column}">`;
        const end = `</${tag}>`;
        return start + this.node.ToHtml() + end;
    }
    ToPlainText(): string {
        return this.node.ToPlainText();
    }
    GetChildren(): INode[] {
        return [this.node];
    }
    ReplaceChild(i: number, node: INode): void {
        if (i != 0) throw new Error('Invalid child index');
        this.node = node;
    }
    HasContent(): boolean {
        return this.node.HasContent();
    }
}

class LineMarkersProcessor implements INodeProcessor {
    get Priority(): number {
        return -999;
    }

    private static getType(node: INode): 'skip' | 'block' | 'inline' {
        if (!node.HasContent()) return 'skip';
        if (node instanceof HtmlNode) {
            if (node.HtmlBefore == '<br/>') return 'skip';
            if (node.HtmlBefore == '<hr />') return 'skip';
            if (node.IsBlockNode) return 'block';
            if (node.HtmlBefore.startsWith('<div')) return 'block';
            if (node.HtmlBefore.startsWith('<pre')) return 'block';
            if (node.HtmlBefore.startsWith('<blockquote')) return 'block';
            if (node.HtmlBefore.startsWith('<h')) return 'block'; // hr and h1-h6
            if (node.HtmlBefore.startsWith('<ul')) return 'block';
            if (node.HtmlBefore.startsWith('<ol')) return 'block';
            if (node.HtmlBefore.startsWith('<p')) return 'block';
            if (node.HtmlBefore.startsWith('<table')) return 'block';
            return 'inline';
        } else if (node instanceof PlainTextNode) {
            return 'inline';
        }
        return 'skip';
    }

    ShouldProcess(node: INode, _scope: string): boolean {
        return LineMarkersProcessor.getType(node) != 'skip';
    }

    Process(parser: Parser, data: ParseData, parentNode: INode | null, node: PlainTextNode | UnprocessablePlainTextNode, scope: string): INode[] {
        if (node instanceof HtmlNode) {
            node.Content = parser.RunProcessor(node, node.Content, this, data, scope);
        }
        return [new LineMarkerNode(LineMarkersProcessor.getType(node) == 'block', node)];
    }
}

config.Processors.push(new LineMarkersProcessor());

export const parser = new Parser(config);
