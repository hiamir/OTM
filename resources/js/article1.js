	




	$(document).ready(function () {
		function getSideBarState() {
			return document.getElementById('HTML')._x_dataStack[0].isSidebarExpanded
		}

		// ASIDE
		($(window).width() < 1024) ? $('#aside nav').height($(window).height() - $('.aside_first').height() + 'px'): $('#aside nav').css('height', 'auto')
		isSidebarExpanded = getSideBarState()

		// DRAWER
		drawer = '<button id="sidebarButtonRight" :show=" if(window.width <1024){(isSidebarExpanded===true) ? drawerBackground=true : drawerBackground=false}"  class="flex lg:relative pl-2 ml-2 " @click="if(window.width<1024){if(isSidebarExpanded===true){isSidebarExpanded=false; drawerBackground=false}else{isSidebarExpanded=true; drawerBackground=true}}else{(isSidebarExpanded===true) ? isSidebarExpanded=false : isSidebarExpanded=true}">'
		drawer += '<svg viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" class="h-8 w-8 transform":class="isSidebarExpanded ? \'rotate-0\' : \'rotate-180\'">'
		drawer += '<path stroke="none" d="M0 0h24v24H0z" fill="none" />'
		drawer += '<line x1="4" y1="6" x2="14" y2="6" />'
		drawer += '<line x1="4" y1="18" x2="14" y2="18" />'
		drawer += '<path d="M4 12h17l-3 -3m0 6l3 -3" />'
		drawer += '</svg>'
		drawer += '</button>'
		drawer += '<div :show="if(window.width <1024) { isSidebarExpanded=true; drawerBackground=false }else{ isSidebarExpanded=true; drawerBackground=false }" :class="isSidebarExpanded ? \'w-80\' : \'w-20\'" id="article-info" class="hidden top-0 right-0 z-50 h-screen p-4 overflow-y-auto transition-transform translate-x-full bg-white w-80 dark:bg-gray-800" tabindex="-1" aria-labelledby="drawer-right-label">'
		drawer += '</div>'
		$('.manuscript_type').append(drawer)



		// AUTHORS
		$('.Article_article_authors .superscript_author').each(function () {
			var text = $(this).text();
			text = text.replace(',', '');
			$(this).text(text);
		})

		//  ADDING ID'S TO REFERENCES
		$(".Content_References_content_reference_text").each(function () {
			let refID = $(this).find(".disappear").text()
			let newID = 0;
			$(this).find(".disappear").text((refID.replace('. ', '')));
			newID = $(this).find(".disappear").text((refID.replace('.', '')));
			console.log(newID.text())
			isNaN(newID.text()) ? "" : $(this).attr('id', 'ref_' + ($(this).find(".disappear").text()));

			$(this).find(".disappear").remove()
			$(this).find("a").remove()
			refTxt = $(this).text();
			$(this).text(null);
			$(this).append('<span class="references">' + refTxt + '</span>')
			$(this).prepend('<div class="flex flex-row justify-start items-start ml-3"><a href="#cite_' + newID.text() + '" class="flex text-lg  mt-[0.5em]"><i class="flex fa-solid fa-arrow-turn-up fa-xs scale-x-[-1]"></i></a></div>')


		})


		//   CONVERT ALL SUPERSCRIPT RANGES TO NUMBERS (-)
		$(".superscript_reference").each(function () {
			let items = ['–', ',']
			let refRangeArray = []
			let newRef = '';
			let refArrayFull = [];
			$.each(items, function (index, value) {
				if (value === ',') {

				}
			})
			// for (i = 0; i <= items.length; i++) {
			// if(items[i] === ','){
			// if ($(this).text().search(items[i]) != -1) {
			// let refArray = $(this).text().split(items[i]);
			if ($(this).text().includes(',') && $(this).text().includes('–')) {

				let refArray = $(this).text().split(',');
				$.each(refArray, function (index, value) {
					if (!value.includes('–')) {
						refArrayFull.push(parseInt(value))
					} else {
						refRangeArray = value.split('–');
						for (i = parseInt(refRangeArray[0]) + 1; i <= parseInt(refRangeArray[1]); i++) {
							refArrayFull.push(i)
						}
					}

				})

			} else if ($(this).text().includes(',')) {
				let refArray = $(this).text().split(',');
				$.each(refArray, function (index, value) {
					refRangeArray = value.split(',');
					$.each(refRangeArray, function (index, value) {
						refArrayFull.push(value)
					})
				})
			} else {
				refArrayFull.push(parseInt($(this).text()))
			}
			if (refArrayFull.length > 1) {
				$.each(refArrayFull, function (index, value) {
					newRef += value + ' ';
				})
			} else {
				newRef += refArrayFull[0]
			}
			$(this).text(newRef.trim());
			// for (i = 0; i <= items.length; i++) {
			// 	if(items[i] === ','){
			// 		if ($(this).text().search(items[i]) != -1) {
			// 			let refArray = $(this).text().split(items[i]);
			// 			console.log(refArray);
			// 			let newRef = refArray[0];
			// 			for (i = parseInt(refArray[0]) + 1; i <= parseInt(refArray[1]); i++) {
			// 				newRef = newRef + ' ' + i;
			// 			}
			// 			$(this).text(newRef.trim());
			// 		}
			// 	}
			// }
		})

		// ADDING CITATION REFERENCE # TAGS
		$(".superscript_reference").each(function () {
			($(this).find('.disappear').remove());
			ref = $(this).text().split(' ');
			parent = $(this);
			if (ref.length === 1) {
				$(this).text(null)
				$(this).prepend('<a id="cite_' + ref[0] + '" class="citation" href="#ref_' + ref[0] +
					'">' + ref[0] + '</a>')
			} else {
				parent.text(null)
				$.each(ref, function (index, value) {
					parent.append('<a id="cite_' + value + '" class="citation" href="#ref_' +
						value + '">' + value + '</a>');
				})
			}
		})

		//	AFFLIATIONS FORMATING
		affiliations = ($('.manuscript_affiliations').html())
		$('.manuscript_affiliations').text(null)

		// CORRESPOONDING AUTHOR
		email = '';
		emails=($('.corresponding_author').text().split(';'))
		$('.manuscript_email p').remove();
		$.each(emails,function(index,value){
			email+='<a class="mail_to" href="mailto:' + $.trim(value) + '">' + $.trim(value) + '</a>'
		})
		email='<p class="Layout_layout_footer_copyright_right_align pt-2 space-x-3"> *Corresponding author: '+email+'</p></p>'
		// '<p class="Layout_layout_footer_copyright_right_align pt-2 space-x-3"> *Corresponding author: '+email+'</p>'
		// $('.manuscript_email').append('<p class="Layout_layout_footer_copyright_right_align"> *Corresponding author: <a class="mail_to" href="mailto:' + email + '">salshamsi@uaeu.ac.ae</a></p>')


		html = '<div class="mb-0 border-b border-slate-300 ">';
		html += '<ul class="flex flex-wrap -mb-px text-sm font-medium text-center border-slate-300" id="default-tab" data-tabs-toggle="#default-tab-content space-x-3" role="tablist">'
		html += '<li class="me-2 border-slate-300" role="presentation">';
		html += '<button class="inline-block pb-2 border-b-2 text-slate-600 font-medium border-slate-300/[0] rounded-t-lg pt-3 mr-4" id="author-affiliations-tab" data-tabs-target="#author-affiliations" type="button" role="tab" aria-controls="author-affiliations" aria-selected="false">Author\'s information</button>';
		html += '</li>';
		// html +='<li class="me-2" role="presentation">';
		// html +='<button class="inline-block pb-2 border-b-0 rounded-t-lg border-slate-300/[0]  hover:text-slate-600 hover:border-slate-300 dark:hover:text-slate-300 pt-3" id="article-info-tab" data-tabs-target="#article-info" type="button" role="tab" aria-controls="article-info" aria-selected="false">Article Info</button>';
		// html +='</li>';
		html += '</ul>';
		html += '</div>';
		html += '<div class="!m-0" id="default-tab-content">';
		html += '<div class="hidden pt-4  rounded-lg bg-slate-0 dark:bg-slate-800" id="author-affiliations" role="tabpanel" aria-labelledby="author-affiliations-tab">';
		html += '<p class="text-sm">' + affiliations + email + '</p>';
		html += '</div>';
		// html +='<div class="hidden p-4 px-0 rounded-lg bg-slate-0 dark:bg-slate-800" id="article-info" role="tabpanel" aria-labelledby="article-info-tab">';
		// 	html +='<p class="text-sm"><span class="article_history">'+ articleIssue+articleinfo+articleOnline+'</span></p>';
		// html +='</div>';

		html += '</div>';

		$('.manuscript_affiliations').append(html)



		// MANUSCRIPT HISTORY
		articleinfo = '';
		online = $('.manuscript_online').text().split(' ')
		onlineTitle = online[0].split(':')
		articleIssue = '<span class="article_issue"><span class="article_history_sub">Issue: </span>' + $('.manuscript_issue').text() + '</span>';
		articleOnline = '<span class="article_online"><span class="article_history_sub">' + onlineTitle[1] + ':</span>' + online[1] + '</span>';
		articleCopyright = '<span class="article_copyright">Copyright © ' + new Date().getFullYear() + '</span></span>';
		$('.manuscript_issue').remove()
		$('.manuscript_online').remove()
		$('.manuscript_history ').each(function () {
			$(this).find('.Info_article_info_text').each(function () {
				info = $(this).text().split(':')
				articleinfo += '<span class="article_info_wrapper"><span class="article_history_sub">' + info[0] + ':</span>' + info[1] + '</span>'
			})

		})
		articleinfo = '<span class="article_history_wrapper">' + articleinfo + '</span>'
		$('.manuscript_history').html(null)
		$('.manuscript_history').append(articleIssue + articleinfo + articleOnline)


		info = ($('.manuscript_history').html())
		$('.manuscript_history').text(null)



		// AUTHOR AFFILIATIONS
		$('#author-affiliations .Article_article_author_address .author_address').each(function () {
			no = $(this).find('.superscript_author').text();
			$(this).parent().prepend('<span class="superscript_author">' + no + '</span>')
			$(this).find('.superscript_author').parent().remove()
		})

		$('#author-affiliations .Article_article_author_address_last .author_address').each(function () {
			no = $(this).find('.superscript_author').text();
			$(this).parent().prepend('<span class="superscript_author">' + no + '</span>')
			$(this).find('.superscript_author').parent().remove()
		})

		$('#author-affiliations .superscript_author').each(function () {
			if ($(this).text() === '') {
				$(this).remove()
			}

		})


		// MANUSCRIPT CONTENT
		$('.manuscript_content').prepend('<p class="Content_Headings_content_heading_1" lang="en-US">Introduction</p>')

		// TIPPY JS
		$('.citation').hover(function () {
			refID = ('#' + $(this).attr('id'))
			id = ($(refID).text());
			console.log($('#ref_' + id).find('.references').text())
			tippy(refID, {
				arrow: false,
				placement: 'top', // top, right, bottom, left
				delay: 5, //ms
				distance: 15, //px or string
				maxWidth: 500, //px or string
				followCursor: true,
				theme: 'tomato',
				ignoreAttributes: true,
				content: $('#ref_' + id).find('.references').text(),
			});
		})

		// MANUSCRIPT ABSTRACT

		$('.Abstract_abstract_text .abstract_italics_semi_bold').each(function () {
			$(this).text(($(this).text().trim().replace(':', '')));
		})
		// absHeading=$('.Abstract_abstract_text')[0].childNodes;
		// abstractText = $('.Abstract_abstract_text')[1].childNodes;
		// abstract='';
		// abstractHeading=(absHeading[0].outerHTML)
		// $.each(abstractText, function(i,e){
		// 	if(e.tagName === 'SPAN' ){
		// 		abstract += e.outerHTML
		// 		$('.Abstract_abstract_text').append('<span class="abstract_text>'+abstractText[i+1].nodeValue.outerHTML+'</span>')
		// 	}
		// })
		// $('.Abstract_abstract_text').text(null)
		// console.log(abstractHeading+abstract)
		// $('.Abstract_abstract_text').html(abstractHeading+abstract)
		// abstractFull=abstractHeading+abstract
		// $('.Abstract_abstract_text').html(abstractFull)



		//	TABLE CONTNENT

		$('.manuscript_content_table').each(function (index, value) {

			caption = $(this).find('.Content_Tables_table_caption').html();
			$(this).find('.Content_Tables_table_caption').remove()
			content = $(this).html();
			$(this).html(null);
			$(this).append('<p class="Content_Tables_table_caption">' + caption + '</p>')
			$(this).append('<div  class="manuscript_content_table_content w-[cWidth\'px\']">' + content + '</div>')
			tableShow = '<div x-data={tableShowID_'+index+':null} class="flex flex-row mt-3 gap-3">'
			tableShow +='<button @click="drawerBackground = true, tableShowID_' + index +'='+index+'"  class="flex text-sm cursor-pointer text-blue-600 hover:underline">Popup table</button>'
			tableShow += '<button @click="drawerBackground = false" class = "inline_table flex text-sm  hover:underline text-blue-600 cursor-pointer" > Collpase Inline </button>'

			tableShow += '<div :class="tableShowID_'+index+' != ' + index +' ? \'hidden\' : \'flex \'" id="table-modal-' + index + '"  tabindex="-1"  class=" overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[10000] justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">'
			tableShow += '<div  class="relative p-4 w-full max-w-7xl max-h-full">'
			tableShow += '<div class="relative z-50 bg-white rounded-none shadow dark:bg-gray-700">'
			tableShow += '<div class="flex items-center justify-center p-4 md:p-5 py-3 !pb-1 border-b rounded-t dark:border-gray-600"><p class="Content_Tables_table_caption_popup !mb-[0px]">' + caption + '</p></p>'
			tableShow += '<button @click="drawerBackground=false, tableShowID_'+index+'=null" type="button" class="flex text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"  >'
			tableShow += '<svg class="w-3 h-3"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">'
			tableShow += '<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>'
			tableShow += '</svg>'
			tableShow += '<span class="sr-only">Close modal</span>'
			tableShow += '</button>'
			tableShow += '</div>'
			tableShow += '<div  class="p-4 md:p-5 space-y-4 overflow-x-auto">' + content + '</div></div></div></div>'
			// tableModal += '<div x-show="drawerBackground" x-transition:enter="transition ease-out duration-300"'
			// tableModal += 'x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"'
			// tableModal += 'x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 "'
			// tableModal += 'x-transition:leave-end="opacity-0 "'
			// tableModal += 'class="bg-gray-900/50 dark:bg-gray-900/80 fixed inset-0 z-30 backdrop-blur-sm max-h-[100vh]"><div></div>'
			tableCaption = '';
			$(this).find('Content_Tables_table_caption_popup').find('.Text-Bold').each(function () {
				tableCaption += $(this).text()
				$(this).remove()
			});
			tableCaption = '<span class="inline Text-Bold mr-1">' + tableCaption + '</span>'
			tableTitle = tableCaption + '<span class="inline Text-Title">' + $(this).find('.Content_Tables_table_caption').text() + '</span>'
			$(this).find('.Content_Tables_table_caption_popup').text('')
			$(this).find('.Content_Tables_table_caption_popup').append(tableTitle)

			$(this).find('.Content_Tables_table_caption').find('.Text-Bold').each(function () {
				tableCaption += $(this).text()
				
				$(this).remove()
			});
			tableCaption = '<span class="inline Text-Bold mr-1">' + tableCaption + '</span>'
			tableTitle = tableCaption + '<span class="inline Text-Title">' + $(this).find('.Content_Tables_table_caption').text() + '</span>'


			$(this).find('.Content_Tables_table_caption').text('')
			$(this).find('.Content_Tables_table_caption').append(tableTitle)
			$(this).append(tableShow)
			// $(this).append(tableModal)
			table_content = $(this).find('.manuscript_content_table_content');
			$(this).find('.inline_table').click(function () {
				$(this).parent().parent().find('.manuscript_content_table_content').slideToggle(function () {
					if ($(this).is(":hidden")) {
						if ($(window).width() < 1024) {
							$(this).closest('.manuscript_content_table').find('.Content_Tables_table_caption').width($(window).width() - 88 + 'px')
						}
						$(this).parent().find('.inline_table').text('Show inline')
					} else {
						if ($(window).width() < 1024) {
							$(this).closest('.manuscript_content_table').find('.Content_Tables_table_caption').width($(this).find('table').width() + 'px')
						}
						$(this).parent().find('.inline_table').text('Collpase inline')
					}
				});
			})
		})
		// Fix width od caption and sub
		isCaptionWindow(false, 'table')

		//	FIGURE CONTNENT

		$('.manuscript_content_figure').each(function (index, value) {
			caption = $(this).find('.Content_Figures_content_figure_caption').html();
            $(this).find('.Content_Figures_content_figure_caption').remove()
            content = $(this).html();
            $(this).html(null);
            $(this).append('<p class="Content_Figures_figure_caption">' + caption + '</p>')
            $(this).append('<div  class="manuscript_content_figure_content w-[cWidth\'px\']">' + content + '</div>')
            figureShow = '<div x-data={figureShowID_'+index+':null} class="flex flex-row mt-3 gap-3">'
            figureShow +='<button @click="drawerBackground = true, figureShowID_' + index +'='+index+'"  class="flex text-sm cursor-pointer text-blue-600 hover:underline">Popup figure</button>'
            figureShow += '<button @click="drawerBackground = false" class = "inline_figure flex text-sm  hover:underline text-blue-600 cursor-pointer" > Collpase Inline </button>'

            figureShow += '<div :class="figureShowID_'+index+' != ' + index +' ? \'hidden\' : \'flex \'" id="figure-modal-' + index + '"  tabindex="-1"  class=" overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[10000] justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">'
            figureShow += '<div  class="relative p-4 w-full max-w-7xl max-h-full">'
            figureShow += '<div class="relative z-50 bg-white rounded-none shadow dark:bg-gray-700">'
            figureShow += '<div class="flex items-center justify-center p-4 md:p-5 py-3 !pb-1 border-b rounded-t dark:border-gray-600"><p class="Content_Figures_content_figure_caption_popup !mb-[0px]">' + caption + '</p></p>'
            figureShow += '<button @click="drawerBackground=false, figureShowID_'+index+'=null" type="button" class="flex text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"  >'
            figureShow += '<svg class="w-3 h-3"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">'
            figureShow += '<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>'
            figureShow += '</svg>'
            figureShow += '<span class="sr-only">Close modal</span>'
            figureShow += '</button>'
            figureShow += '</div>'
            figureShow += '<div  class="p-4 md:p-5 space-y-4 overflow-x-auto">' + content + '</div></div></div></div>'





			$(this).append(figureShow)
			figure_content = $(this).find('.manuscript_content_figure_content');
			$(this).find('.inline_figure').click(function () {
				$(this).parent().parent().find('.manuscript_content_figure_content').slideToggle(function () {
					if ($(this).is(":hidden")) {
						if ($(window).width() < 1024) {
							$(this).closest('.manuscript_content_figure').find('.Content_figures_figure_caption').width($(window).width() - 88 + 'px')
						}
						$(this).parent().find('.inline_figure').text('Show inline')
					} else {
						if ($(window).width() < 1024) {
							$(this).closest('.manuscript_content_figure').find('.Content_figures_figure_caption').width($(this).find('.manuscript_content_figure').innerWidth() + 'px')
						}
						$(this).parent().find('.inline_figure').text('Collpase inline')
					}
				});
			})
		})
		// Fix width od caption and sub
		isCaptionWindow(false, 'figure')

		// SIDEBAR BUTTON

	})

	//	WINDOWD RESIZE
	$(window).on('resize', function () {
		
		if($(window).width() < 1024) { 
			$('#aside nav').height($(window).height() - $('.aside_first').height() + 'px') 
		}else{
			$('#aside nav').css('height', 'auto')
			$('.manuscript_content_table').each(function(){
				$(this).css('width',+$("#content").width()+'px');
			})
			$('.manuscript_content_figure').each(function(){
				$(this).css('width',+$("#content").width()+'px');
			})
		}
		 

		isCaptionWindow(true)
	});

	function captions($element, $caption) {
		return $($element).each(function () {
			$(this).css('width', $(window).width() - 68 + 'px')
			$(this).find($caption).css('minWidth', $(window).width() - 88 + 'px')
			$(this).find($caption).css('width', $(this).find('table').width() + 'px')
			$(this).find($caption).css('width', $(this).find('table').width() + 'px')
		})
	}

	function isCaptionWindow($isResize, $captionElement = null) {
		if ($isResize) {

			if ($(window).width() < 1024) {
				captions('.manuscript_content_table', '.Content_Tables_table_caption')
				captions('.manuscript_content_figure', '.Content_Figures_figure_caption')
			} else {
				content_width = $("header nav").width() - $('.aside').width()
				$('.manuscript_content_table').css('width', content_width + 'px')
				$('.manuscript_content_figure').css('width', 100 + '%')
			}

		} else {
			switch ($captionElement) {
				case 'table':
					if ($(window).width() < 1024) {
						captions('.manuscript_content_table', '.Content_Tables_table_caption')
					} else {


						content_width = $("header nav").width() - $('#aside').width()


						$('.manuscript_content_table').css('width', 100 + '%')
						// $('.manuscript_content_table').css('maxWidth', content_width+'px')
					}
					break;

				case 'figure':
					if ($(window).width() < 1024) {
						captions('.manuscript_content_figure', '.Content_Figures_figure_caption')
					} else {
						$('.manuscript_content_figure').css('width', 100 + '%')
					}
					break;

				default:
					alert('None')

			}
		}
	}