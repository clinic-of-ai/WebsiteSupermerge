import React from 'react'
import './FAQ1.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function FAQ1 () {
	return (
		<div className='FAQ1_FAQ1'>
			<div className='Container'>
				<div className='SectionTitle'>
					<span className='FAQs'>FAQs</span>
					<span className='LoremipsumdolorsitametconsecteturadipiscingelitSuspendissevariusenimineroselementumtristique'>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.</span>
				</div>
				<div className='Accordion'>
					<div className='AccordionItem'>
						<div className='Divider'/>
						<div className='Title'>
							<span className='Questiontextgoeshere'>Question text goes here</span>
							<div className='Icon'>
								<img className='Vector' src = {ImgAsset.FAQ1_Vector} />
							</div>
						</div>
					</div>
					<div className='AccordionItem_1'>
						<div className='Divider_1'/>
						<div className='Title_1'>
							<span className='Questiontextgoeshere_1'>Question text goes here</span>
							<div className='Icon_1'>
								<img className='Vector_1' src = {ImgAsset.FAQ1_Vector_1} />
							</div>
						</div>
					</div>
					<div className='AccordionItem_2'>
						<div className='Divider_2'/>
						<div className='Title_2'>
							<span className='Questiontextgoeshere_2'>Question text goes here</span>
							<div className='Icon_2'>
								<img className='Vector_2' src = {ImgAsset.FAQ1_Vector_2} />
							</div>
						</div>
					</div>
					<div className='AccordionItem_3'>
						<div className='Divider_3'/>
						<div className='Title_3'>
							<span className='Questiontextgoeshere_3'>Question text goes here</span>
							<div className='Icon_3'>
								<img className='Vector_3' src = {ImgAsset.FAQ1_Vector_3} />
							</div>
						</div>
					</div>
					<div className='AccordionItem_4'>
						<div className='Divider_4'/>
						<div className='Title_4'>
							<span className='Questiontextgoeshere_4'>Question text goes here</span>
							<div className='Icon_4'>
								<img className='Vector_4' src = {ImgAsset.FAQ1_Vector_4} />
							</div>
						</div>
					</div>
					<div className='Divider_5'/>
				</div>
				<div className='Content'>
					<div className='Content_1'>
						<span className='Stillhaveaquestion'>Still have a question?</span>
						<span className='Loremipsumdolorsitametconsecteturadipiscingelit'>Lorem ipsum dolor sit amet, consectetur adipiscing elit. </span>
					</div>
					<undefined className='Button'/>
				</div>
			</div>
		</div>
	)
}